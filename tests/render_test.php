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
assert(str_contains($html, '<link rel="icon" href="/favicon.ico">')); // SEO tools probe this path directly, not just the <link> tags
assert(str_contains($html, 'href="https://news.ycombinator.com/user?id=mortz"')); // an actual profile, not just the HN homepage
assert(str_contains($html, '<a class="no-print" id="cv-download" href="/cv.txt" download')); // real file, works without JS
assert(!str_contains($html, 'fonts.googleapis.com')); // self-hosted now, no external font request
assert(substr_count($html, '<li class="card cv-row') === 12); // same 12 entries, now real list items
assert(str_contains($html, '<ol style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px">'));
assert(str_contains($html, '<ul style="display:flex;gap:8px;flex-wrap:wrap;list-style:none;margin:0;padding:0">')); // skills list
assert(str_contains($html, 'aria-labelledby="cv-heading"') && str_contains($html, 'id="cv-heading"'));
assert(str_contains($html, 'aria-labelledby="skills-heading"') && str_contains($html, 'id="skills-heading"'));
assert(str_contains($html, 'aria-labelledby="projects-heading"') && str_contains($html, 'id="projects-heading"'));
assert(preg_match('/<h3 style="margin:0;font-size:16px;font-weight:600;color:var\(--text\)">/', $html) === 1); // project names are real headings
assert(str_contains($html, '<a href="/uses">uses</a>'));
assert(substr_count($html, 'rel="me"') === 3); // GitHub, LinkedIn, Hacker News identity links
assert(str_contains($html, 'href="https://github.com/mortzdk/onion">Onion</a>, my multi-layer load balancer')); // "now" block
assert(str_contains($html, 'aria-labelledby="homelab-heading"') && str_contains($html, 'id="homelab-heading"'));
assert(str_contains($html, 'aria-labelledby="contact-heading"') && str_contains($html, 'id="contact-heading"'));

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
