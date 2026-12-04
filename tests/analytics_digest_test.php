<?php
declare(strict_types=1);

require __DIR__ . '/../src/analytics/db.php';
require __DIR__ . '/../src/analytics/digest.php';

$pdo = analytics_pdo();
$pdo->exec('DELETE FROM hits'); $pdo->exec('DELETE FROM events');

// zero-data case must not crash
$empty = build_digest($pdo, new DateTimeImmutable('2026-12-01'), new DateTimeImmutable('2026-12-08'));
assert(str_contains($empty, '0 pageviews'));

$pdo->exec("INSERT INTO hits (ts, path, query, referrer_host, referrer_path, ua_raw, browser, browser_version, os, device_type, accept_language, visitor_hash) VALUES
    ('2026-12-03 10:00:00', '/', '', 'news.ycombinator.com', '/item', 'x', 'Chrome', '131', 'Windows', 'desktop', 'en-US', 'h1'),
    ('2026-12-03 11:00:00', '/', '', NULL, NULL, 'x', 'Firefox', '132', 'Linux', 'desktop', 'en-US', 'h1'),
    ('2026-12-03 12:00:00', '/cv', '', NULL, NULL, 'x', 'Chrome', '131', 'Windows', 'desktop', 'en-US', 'h2')");
$pdo->exec("INSERT INTO events (ts, path, event_name, visitor_hash) VALUES ('2026-12-03 10:05:00', '/', 'cv_download', 'h1')");

$digest = build_digest($pdo, new DateTimeImmutable('2026-12-01'), new DateTimeImmutable('2026-12-08'));
assert(str_contains($digest, '3 pageviews'));
assert(str_contains($digest, '2 unique visitors')); // h1, h2
assert(str_contains($digest, 'news.ycombinator.com'));
assert(str_contains($digest, 'cv_download: 1'));

echo "analytics_digest_test: all assertions passed\n";
