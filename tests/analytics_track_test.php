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

// an event name containing an embedded newline must be rejected outright (digest-injection guard)
$logged = [];
$injectedEventName = handle_track_request(json_encode(['event' => "pageview\n\nFAKE SECTION\nsomething: 999"]), 'Mozilla/5.0 Test', '203.0.113.5', $fakeLogEvent);
assert($injectedEventName['ok'] === false && count($logged) === 0);

// a bare trailing newline must also be rejected: PCRE's `$` without the D modifier matches before
// one trailing newline, so this is a distinct regression case from the multi-line one above
$logged = [];
$trailingNewline = handle_track_request(json_encode(['event' => "pageview\n"]), 'Mozilla/5.0 Test', '203.0.113.5', $fakeLogEvent);
assert($trailingNewline['ok'] === false && count($logged) === 0);

// a valid event name with a detail field containing an embedded newline is accepted, but the newline
// (and any other control character) must be stripped before it reaches $logEvent's $detail argument
$logged = [];
$injectedDetail = handle_track_request(json_encode(['event' => 'pageview', 'tz' => "Europe/Copenhagen\n\nFAKE SECTION\nsomething: 999"]), 'Mozilla/5.0 Test', '203.0.113.5', $fakeLogEvent);
assert($injectedDetail['ok'] === true && count($logged) === 1);
assert($logged[0][1]['tz'] === 'Europe/CopenhagenFAKE SECTIONsomething: 999');
assert(!str_contains($logged[0][1]['tz'], "\n"));

echo "analytics_track_test: all assertions passed\n";
