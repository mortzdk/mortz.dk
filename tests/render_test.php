<?php
declare(strict_types=1);

ob_start();
include __DIR__ . '/../public/index.php';
$html = ob_get_clean();

assert(str_contains($html, '<h1 class="hero-title" style="margin:0 0 8px;font-size:40px;line-height:1.2;color:var(--text)">Morten Houmøller Nygaard</h1>'));
assert(str_contains($html, 'data-theme="dark"')); // default theme
assert(str_contains($html, (string) copyright_year())); // dynamic year present, not a literal 2026
assert(str_contains($html, 'id="bio"'));
assert(str_contains($html, 'id="contact"'));
assert(substr_count($html, 'class="card cv-row') === 12); // 3 cvEarly + 9 cvRest

echo "render_test: all assertions passed\n";
