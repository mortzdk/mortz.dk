<?php
declare(strict_types=1);

require __DIR__ . '/../src/analytics/hash.php';
require __DIR__ . '/../src/analytics/ua.php';
require __DIR__ . '/../src/analytics/db.php';
require __DIR__ . '/../src/analytics/log.php';

$pdo = analytics_pdo(); // uses ANALYTICS_TEST_DSN when set
$pdo->exec('DELETE FROM hits'); $pdo->exec('DELETE FROM events');

log_hit($pdo, [
    'path' => '/', 'query' => '', 'referrer' => 'https://news.ycombinator.com/item?id=1',
    'ua' => 'Mozilla/5.0 Test', 'acceptLanguage' => 'en-US', 'ip' => '203.0.113.5',
    'now' => new DateTimeImmutable('2026-12-04T10:00:00Z'), 'salt' => 'test-salt',
]);
$row = $pdo->query('SELECT * FROM hits')->fetch(PDO::FETCH_ASSOC);
assert($row['path'] === '/');
assert($row['referrer_host'] === 'news.ycombinator.com');
assert(strlen($row['visitor_hash']) === 64);

log_event($pdo, 'cv_download', [
    'path' => '/', 'ua' => 'Mozilla/5.0 Test', 'ip' => '203.0.113.5',
    'now' => new DateTimeImmutable('2026-12-04T10:05:00Z'), 'salt' => 'test-salt',
]);
$ev = $pdo->query("SELECT * FROM events WHERE event_name = 'cv_download'")->fetch(PDO::FETCH_ASSOC);
assert($ev !== false);

// an oversized detail (bigger than the VARCHAR(1024) column) must be capped, not fail the insert
log_event($pdo, 'oversized_detail', [
    'path' => '/', 'ua' => 'Mozilla/5.0 Test', 'ip' => '203.0.113.5',
    'now' => new DateTimeImmutable('2026-12-04T10:06:00Z'), 'salt' => 'test-salt',
    'detail' => str_repeat('x', 5000),
]);
$big = $pdo->query("SELECT * FROM events WHERE event_name = 'oversized_detail'")->fetch(PDO::FETCH_ASSOC);
assert($big !== false && strlen($big['detail']) === 1024);

// an oversized Accept-Language value (bigger than the VARCHAR(64) column) must be capped at exactly
// 64 bytes, not fail the insert with MariaDB's strict-mode "Data too long" error
log_hit($pdo, [
    'path' => '/', 'query' => '', 'referrer' => null,
    'ua' => 'Mozilla/5.0 Test', 'acceptLanguage' => str_repeat('a', 70), 'ip' => '203.0.113.5',
    'now' => new DateTimeImmutable('2026-12-04T10:10:00Z'), 'salt' => 'test-salt',
]);
$langRow = $pdo->query('SELECT * FROM hits ORDER BY id DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
assert($langRow !== false && strlen($langRow['accept_language']) === 64);

// hits.path must store only the path, not the query string duplicated from the separate `query` column
log_hit($pdo, [
    'path' => '/cv?utm_source=linkedin&ref=abc', 'query' => 'utm_source=linkedin&ref=abc', 'referrer' => null,
    'ua' => 'Mozilla/5.0 Test', 'acceptLanguage' => 'en-US', 'ip' => '203.0.113.5',
    'now' => new DateTimeImmutable('2026-12-04T10:11:00Z'), 'salt' => 'test-salt',
]);
$pathRow = $pdo->query('SELECT * FROM hits ORDER BY id DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
assert($pathRow !== false && $pathRow['path'] === '/cv');

// a broken PDO must not throw out of log_hit()
$testDsn = getenv('ANALYTICS_TEST_DSN');
if ($testDsn !== false) {
    // pdo_sqlite is unavailable in this sandbox; stand in with a real connection to a
    // database that has no `hits` table, which fails the INSERT the same way.
    $brokenDsn = preg_replace('/dbname=[^;]+/', 'dbname=mysql', $testDsn);
    $brokenPdo = new PDO(
        (string) $brokenDsn,
        getenv('ANALYTICS_TEST_DB_USER') ?: null,
        getenv('ANALYTICS_TEST_DB_PASS') ?: null
    );
} else {
    $brokenPdo = new PDO('sqlite::memory:'); // no `hits` table here -> INSERT will fail
}
log_hit($brokenPdo, ['path'=>'/', 'query'=>'', 'referrer'=>null, 'ua'=>'x', 'acceptLanguage'=>null,
    'ip'=>'127.0.0.1', 'now'=>new DateTimeImmutable(), 'salt'=>'s']); // must not throw

echo "analytics_log_test: all assertions passed\n";
