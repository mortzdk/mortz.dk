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
assert(count(homelab()) === 4);
assert(homelab()[0]['links'][0]['url'] === 'https://github.com/mortzdk/mortz.dk');
assert(homelab()[2]['links'][0]['url'] === 'https://github.com/mortzdk/onion');

$goSkill = array_values(array_filter(skill_notes(), fn ($s) => $s['name'] === 'Go'))[0];
assert($goSkill['links'][0]['url'] === 'https://github.com/mortzdk/rhizo');
$cSkill = array_values(array_filter(skill_notes(), fn ($s) => $s['name'] === 'C'))[0];
assert(count($cSkill['links']) === 2 && $cSkill['links'][1]['url'] === 'https://github.com/mortzdk/onion');
assert(count(repos('/nonexistent/github-cache.json')) === 4);
foreach (repos('/nonexistent/github-cache.json') as $r) {
    assert(isset($r['name'], $r['desc'], $r['lang'], $r['url'], $r['forkUrl'], $r['stars'], $r['forks']));
    assert(is_int($r['stars']) && is_int($r['forks']));
}

echo "data_test: all assertions passed\n";

// repos() reads the cache file when present
file_put_contents('/tmp/test-github-cache.json', json_encode([
    ['name' => 'Foo', 'desc' => 'bar', 'lang' => 'Go', 'url' => 'https://x', 'forkUrl' => 'https://x/fork'],
]));
$fromCache = repos('/tmp/test-github-cache.json');
assert(count($fromCache) === 1 && $fromCache[0]['name'] === 'Foo');
unlink('/tmp/test-github-cache.json');

$fallback = repos('/nonexistent/github-cache.json');
assert(count($fallback) === 4); // the original static placeholder list

// a cache file that exists but is malformed falls back to the static list
file_put_contents('/tmp/test-github-cache-malformed.json', '{"name": "Foo", this is not json');
$malformed = repos('/tmp/test-github-cache-malformed.json');
assert(count($malformed) === 4);
unlink('/tmp/test-github-cache-malformed.json');

// valid JSON that is not a list (an object) also falls back to the static list
file_put_contents('/tmp/test-github-cache-object.json', json_encode(['name' => 'Foo']));
$notList = repos('/tmp/test-github-cache-object.json');
assert(count($notList) === 4);
unlink('/tmp/test-github-cache-object.json');

echo "data_test: cache fallback assertions passed\n";
