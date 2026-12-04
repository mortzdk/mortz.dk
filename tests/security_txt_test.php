<?php
declare(strict_types=1);

require __DIR__ . '/../src/view/security_txt.php';

$txt = security_txt(new DateTimeImmutable('2026-12-04 18:38:34', new DateTimeZone('UTC')));
assert(str_contains($txt, 'Contact: mailto:contact@mortz.dk'));
assert(str_contains($txt, 'Expires: 2027-12-04T18:38:34Z')); // one year out, not a fixed date
assert(str_contains($txt, 'Canonical: https://mortz.dk/.well-known/security.txt'));

// Expires must track the given $now in UTC, not the caller's local calendar day.
$fromCopenhagen = security_txt(new DateTimeImmutable('2026-12-05 00:30:00', new DateTimeZone('Europe/Copenhagen')));
assert(str_contains($fromCopenhagen, 'Expires: 2027-12-04T23:30:00Z'));

echo "security_txt_test: all assertions passed\n";
