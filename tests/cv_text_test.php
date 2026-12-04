<?php
declare(strict_types=1);

require __DIR__ . '/../src/view/cv_text.php';

$early = [
    ['year' => '2008–2011', 'kind' => 'education', 'text' => 'HHX', 'tags' => ['Business & commerce']],
];
$rest = [
    ['year' => '2016–', 'kind' => 'job', 'text' => 'Senior Software Engineer — Webbook', 'tags' => ['API design', 'SSO']],
];
$skills = ['Go', 'PHP', 'C'];

$text = cv_text($early, $rest, $skills);

assert(str_starts_with($text, "MORTEN HOUMØLLER NYGAARD\n"));
assert(str_contains($text, 'Senior Software Engineer @ Webbook'));
assert(str_contains($text, 'https://github.com/mortzdk/'));
assert(str_contains($text, 'TIMELINE'));
assert(str_contains($text, '2008–2011      [education] HHX'));
assert(str_contains($text, '               Business & commerce')); // tag continuation line, padded to match the year column
assert(str_contains($text, '2016–          [job] Senior Software Engineer — Webbook'));
assert(str_contains($text, 'SKILLS'));
assert(str_contains($text, 'Go, PHP, C'));
assert(str_ends_with($text, "\n")); // real text file, trailing newline

// an entry with no tags must not emit an empty continuation line
$noTags = cv_text([], [['year' => '2004–2008', 'kind' => 'job', 'text' => 'Mail Distribution Boy', 'tags' => []]], []);
assert(str_contains($noTags, "Mail Distribution Boy\n\nSKILLS")); // straight to the blank line before SKILLS, no stray continuation line

echo "cv_text_test: all assertions passed\n";
