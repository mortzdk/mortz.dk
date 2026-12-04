<?php
declare(strict_types=1);

require __DIR__ . '/../public/track.php';

$logged = [];
$fakeLogEvent = function (string $event, array $detail) use (&$logged): void { $logged[] = [$event, $detail]; };

$ok = handle_track_request(json_encode(['event' => 'theme_toggle', 'path' => '/', 'tz' => 'Europe/Copenhagen',
    'viewport' => 'desktop', 'dpr' => '2x', 'connection' => '4g', 'lang' => 'en-US']), 'Mozilla/5.0 Test', '203.0.113.5', $fakeLogEvent);
assert($ok['ok'] === true && count($logged) === 1 && $logged[0][0] === 'theme_toggle');

$malformed = handle_track_request('not json', 'Mozilla/5.0 Test', '203.0.113.5', $fakeLogEvent);
assert($malformed['ok'] === false); // rejected cleanly, no crash

$missingEvent = handle_track_request(json_encode(['path' => '/']), 'Mozilla/5.0 Test', '203.0.113.5', $fakeLogEvent);
assert($missingEvent['ok'] === false);

echo "analytics_track_test: all assertions passed\n";
