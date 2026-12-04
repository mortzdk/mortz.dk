<?php
declare(strict_types=1);

require __DIR__ . '/../src/analytics/hash.php';

$day1 = new DateTimeImmutable('2026-12-04');
$day2 = new DateTimeImmutable('2026-12-05');

$a = daily_visitor_hash('203.0.113.5', 'Mozilla/5.0 Test', $day1, 'salt1');
$b = daily_visitor_hash('203.0.113.5', 'Mozilla/5.0 Test', $day1, 'salt1');
assert($a === $b); // same inputs, same day -> same hash

$c = daily_visitor_hash('203.0.113.5', 'Mozilla/5.0 Test', $day2, 'salt1');
assert($a !== $c); // different day -> different hash

$d = daily_visitor_hash('203.0.113.5', 'Mozilla/5.0 Test', $day1, 'salt2');
assert($a !== $d); // different salt -> different hash

assert(preg_match('/^[a-f0-9]{64}$/', $a) === 1);

// analytics_hash_salt() must throw rather than fall back to a known default -- a fallback
// literal would be public knowledge now that this source is public, defeating the salt.
putenv('ANALYTICS_HASH_SALT'); // ensure unset
try {
    analytics_hash_salt();
    assert(false); // unreachable: the line above must throw
} catch (RuntimeException $e) {
    // expected
}

putenv('ANALYTICS_HASH_SALT=real-salt-value');
assert(analytics_hash_salt() === 'real-salt-value');
putenv('ANALYTICS_HASH_SALT'); // leave env clean for any later test in the same process

echo "analytics_hash_test: all assertions passed\n";
