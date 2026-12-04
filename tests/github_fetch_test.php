<?php
// tests/github_fetch_test.php
require __DIR__ . '/../src/github/fetch.php';

$fixture = json_encode([
    ['full_name' => 'mortzdk/heavy-hitters', 'description' => 'Thesis code.', 'language' => null,
     'html_url' => 'https://github.com/mortzdk/heavy-hitters', 'pushed_at' => '2026-11-01T00:00:00Z', 'stargazers_count' => 5],
    ['full_name' => 'mortzdk/Websocket', 'description' => 'A WebSocket server in C.', 'language' => 'C',
     'html_url' => 'https://github.com/mortzdk/Websocket', 'pushed_at' => '2024-01-01T00:00:00Z',
     'stargazers_count' => 42, 'forks_count' => 7],
    ['full_name' => 'mortzdk/fyne', 'description' => 'A fork.', 'language' => 'Go',
     'html_url' => 'https://github.com/mortzdk/fyne', 'pushed_at' => '2026-10-01T00:00:00Z', 'fork' => true],
    ['full_name' => 'mortzdk/jsCache', 'description' => 'No star data at all.', 'language' => 'JavaScript',
     'html_url' => 'https://github.com/mortzdk/jsCache', 'pushed_at' => '2026-12-01T00:00:00Z'],
]);
$fakeHttpGet = fn(string $url): string => $fixture;

$repos = fetch_repos($fakeHttpGet, 'mortzdk');
assert(count($repos) === 3); // forked repo excluded
// Websocket has fewer stars but the most recent pushed_at: stars-descending sort
// must still put it first, which would fail under the old pushed_at-based sort.
assert($repos[0]['name'] === 'Websocket'); // sorted by stars descending, not recency
assert($repos[0]['lang'] === 'C');
assert($repos[0]['url'] === 'https://github.com/mortzdk/Websocket');
assert($repos[0]['forkUrl'] === 'https://github.com/mortzdk/Websocket/fork');
assert($repos[0]['stars'] === 42);
assert($repos[0]['forks'] === 7);
assert($repos[1]['name'] === 'heavy-hitters');
assert($repos[1]['lang'] === ''); // null language -> empty string, never "null"
assert($repos[1]['stars'] === 5);
assert($repos[1]['forks'] === 0); // forks_count omitted -> defaults to 0
assert($repos[2]['name'] === 'jsCache');
assert($repos[2]['stars'] === 0); // stargazers_count omitted entirely -> defaults to 0
assert($repos[2]['forks'] === 0); // forks_count omitted entirely -> defaults to 0
foreach ($repos as $r) {
    assert($r['name'] !== 'fyne'); // forks never appear in the result
}

$failingHttpGet = fn(string $url): bool => false;
$threw = false;
try { fetch_repos($failingHttpGet, 'mortzdk'); } catch (RuntimeException $e) { $threw = true; }
assert($threw);

$rateLimitedHttpGet = fn(string $url): string => '{"message":"API rate limit exceeded","documentation_url":"https://docs.github.com/rest"}';
$threwOnRateLimit = false;
try { fetch_repos($rateLimitedHttpGet, 'mortzdk'); } catch (RuntimeException $e) { $threwOnRateLimit = true; }
assert($threwOnRateLimit);

echo "github_fetch_test: all assertions passed\n";
