<?php
declare(strict_types=1);

ob_start();
include __DIR__ . '/../public/uses.php';
$html = ob_get_clean();

assert(str_contains($html, '<title>Uses — Morten Houmøller Nygaard</title>'));
assert(str_contains($html, '<link rel="canonical" href="https://mortz.dk/uses">'));
assert(str_contains($html, (string) copyright_year()));
assert(str_contains($html, 'Raspberry Pi Model B Rev 2'));
assert(str_contains($html, 'href="/#homelab"'));
assert(str_contains($html, 'href="https://github.com/mortzdk/onion"'));

echo "uses_test: all assertions passed\n";
