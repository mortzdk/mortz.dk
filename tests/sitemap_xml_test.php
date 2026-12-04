<?php
declare(strict_types=1);

require __DIR__ . '/../src/view/sitemap_xml.php';

$xml = sitemap_xml(new DateTimeImmutable('2026-12-04 10:00:00', new DateTimeZone('UTC')));
assert(str_contains($xml, '<loc>https://mortz.dk/</loc>'));
assert(str_contains($xml, '<loc>https://mortz.dk/uses</loc>'));
assert(substr_count($xml, '<lastmod>2026-12-04</lastmod>') === 2); // both urls dated
assert(!str_contains($xml, 'changefreq')); // Google documents both as ignored; omitted deliberately
assert(!str_contains($xml, 'priority'));

// lastmod must track the UTC calendar day, not the caller's local one -- a Copenhagen evening
// after 23:00 local (UTC+1 in December) is already the next UTC day.
$crossMidnight = sitemap_xml(new DateTimeImmutable('2026-12-05 00:30:00', new DateTimeZone('Europe/Copenhagen')));
assert(str_contains($crossMidnight, '<lastmod>2026-12-04</lastmod>'));

$valid = simplexml_load_string($xml);
assert($valid !== false); // well-formed XML

echo "sitemap_xml_test: all assertions passed\n";
