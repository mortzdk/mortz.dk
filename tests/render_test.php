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
assert(str_contains($html, '<link rel="icon" href="/favicon.ico">')); // SEO tools probe this path directly, not just the <link> tags
assert(str_contains($html, 'href="https://news.ycombinator.com/user?id=mortz"')); // an actual profile, not just the HN homepage
assert(str_contains($html, '<a class="no-print" id="cv-download" href="/cv.txt" download')); // real file, works without JS

// I2: failed-submission POST must land back on the contact section, not the page top.
assert(str_contains($html, 'action="/contact.php#contact"'));

// I1: honeypot must be removed from the accessibility tree, not just visually hidden.
assert(preg_match('/<div class="visually-hidden" aria-hidden="true">\s*<input name="website"/', $html) === 1);

// I2: error text must be announced via role="alert" when rendered.
$contactErrors = ['_general' => 'Something went wrong.', 'name' => 'Please enter your name.'];
$contactValues = ['name' => '', 'email' => '', 'message' => ''];
ob_start();
include __DIR__ . '/../public/index.php';
$errorHtml = ob_get_clean();
assert(str_contains($errorHtml, 'role="alert"') && substr_count($errorHtml, 'role="alert"') >= 2);
assert(str_contains($errorHtml, 'Something went wrong.'));

echo "render_test: all assertions passed\n";
