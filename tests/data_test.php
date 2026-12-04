<?php
declare(strict_types=1);

require __DIR__ . '/../src/data/cv.php';
require __DIR__ . '/../src/data/skills.php';
require __DIR__ . '/../src/data/homelab.php';
require __DIR__ . '/../src/data/repos.php';

assert(count(cv_early()) === 3);
assert(count(cv_rest()) === 9);
assert(cv_rest()[8]['kind'] === 'job' && str_contains(cv_rest()[8]['text'], 'Webbook'));
assert(count(skills()) === 18);
assert(count(skill_notes()) === 14);
assert(count(homelab()) === 2);
assert(count(repos()) === 4);
foreach (repos() as $r) {
    assert(isset($r['name'], $r['desc'], $r['lang'], $r['url'], $r['forkUrl']));
}

echo "data_test: all assertions passed\n";
