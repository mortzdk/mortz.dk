<?php
// tests/github_fetch_test.php
require __DIR__ . '/../src/github/fetch.php';

$fixture = json_encode([
    ['full_name' => 'mortzdk/heavy-hitters', 'description' => 'Thesis code.', 'language' => null,
     'html_url' => 'https://github.com/mortzdk/heavy-hitters', 'pushed_at' => '2024-01-01T00:00:00Z'],
    ['full_name' => 'mortzdk/Websocket', 'description' => 'A WebSocket server in C.', 'language' => 'C',
     'html_url' => 'https://github.com/mortzdk/Websocket', 'pushed_at' => '2026-11-01T00:00:00Z'],
    ['full_name' => 'mortzdk/fyne', 'description' => 'A fork.', 'language' => 'Go',
     'html_url' => 'https://github.com/mortzdk/fyne', 'pushed_at' => '2026-10-01T00:00:00Z', 'fork' => true],
]);
$fakeHttpGet = fn(string $url): string => $fixture;

$repos = fetch_repos($fakeHttpGet, 'mortzdk');
assert(count($repos) === 2); // forked repo excluded
assert($repos[0]['name'] === 'Websocket'); // most recently pushed first
assert($repos[0]['lang'] === 'C');
assert($repos[0]['url'] === 'https://github.com/mortzdk/Websocket');
assert($repos[0]['forkUrl'] === 'https://github.com/mortzdk/Websocket/fork');
assert($repos[1]['lang'] === ''); // null language -> empty string, never "null"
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
