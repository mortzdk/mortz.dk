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

$pageviewDetail1 = json_encode(['event' => 'pageview', 'path' => '/', 'tz' => 'Europe/Copenhagen', 'connection' => '4g']);
$pageviewDetail2 = json_encode(['event' => 'pageview', 'path' => '/', 'tz' => 'Europe/Copenhagen', 'connection' => 'wifi']);
$pageviewDetail3 = json_encode(['event' => 'pageview', 'path' => '/cv', 'tz' => 'America/New_York', 'connection' => '4g']);
$stmt = $pdo->prepare('INSERT INTO events (ts, path, event_name, visitor_hash, detail) VALUES (:ts, :path, :event_name, :visitor_hash, :detail)');
$stmt->execute(['ts' => '2026-12-03 10:01:00', 'path' => '/', 'event_name' => 'pageview', 'visitor_hash' => 'h1', 'detail' => $pageviewDetail1]);
$stmt->execute(['ts' => '2026-12-03 11:01:00', 'path' => '/', 'event_name' => 'pageview', 'visitor_hash' => 'h1', 'detail' => $pageviewDetail2]);
$stmt->execute(['ts' => '2026-12-03 12:01:00', 'path' => '/cv', 'event_name' => 'pageview', 'visitor_hash' => 'h2', 'detail' => $pageviewDetail3]);

$digest = build_digest($pdo, new DateTimeImmutable('2026-12-01'), new DateTimeImmutable('2026-12-08'));
assert(str_contains($digest, '3 pageviews'));
assert(str_contains($digest, '2 unique visitors')); // h1, h2
assert(str_contains($digest, 'news.ycombinator.com'));
assert(str_contains($digest, 'cv_download: 1'));
assert(str_contains($digest, 'Europe/Copenhagen: 2'));
assert(str_contains($digest, 'America/New_York: 1'));
assert(str_contains($digest, '4g: 2'));
assert(str_contains($digest, 'wifi: 1'));

// Timezone boundary: $from/$to built in a non-UTC timezone (Europe/Copenhagen, UTC+1 in December)
// must be converted to UTC before being bound into the SQL range, or rows in the UTC+1 offset window
// are silently dropped/included on the wrong side of the boundary.
$pdo->exec('DELETE FROM hits'); $pdo->exec('DELETE FROM events');

$tzFrom = new DateTimeImmutable('2026-12-01 00:00:00', new DateTimeZone('Europe/Copenhagen'));
$tzTo = new DateTimeImmutable('2026-12-08 00:00:00', new DateTimeZone('Europe/Copenhagen'));
// UTC-converted lower bound is 2026-11-30 23:00:00 UTC (Copenhagen is UTC+1 in December).
$stmt = $pdo->prepare('INSERT INTO hits (ts, path, query, referrer_host, referrer_path, ua_raw, browser, browser_version, os, device_type, accept_language, visitor_hash) VALUES (:ts, \'/\', \'\', NULL, NULL, \'x\', \'Chrome\', \'131\', \'Windows\', \'desktop\', \'en-US\', :vh)');
$stmt->execute(['ts' => '2026-11-30 23:00:01', 'vh' => 'in-bound']); // just after the UTC-converted lower bound
$stmt->execute(['ts' => '2026-11-30 22:59:59', 'vh' => 'out-of-bound']); // just before it

$tzDigest = build_digest($pdo, $tzFrom, $tzTo);
assert(str_contains($tzDigest, '1 pageviews')); // only the in-bound row counted, not both
assert(str_contains($tzDigest, '2026-12-01 to 2026-12-08')); // header keeps the original local dates

echo "analytics_digest_test: all assertions passed\n";
