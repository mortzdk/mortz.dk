<?php
declare(strict_types=1);

// Reads the GitHub repo cache written by bin/refresh-github-cache.php. Falls back to the static
// placeholder list when the cache file is missing, unreadable, malformed, or not a JSON array.
function repos(string $cachePath = __DIR__ . '/../../var/github-cache.json'): array {
    if (is_file($cachePath) && is_readable($cachePath)) {
        $decoded = json_decode((string) file_get_contents($cachePath), true);
        if (is_array($decoded) && array_is_list($decoded)) {
            return $decoded;
        }
    }

    return [
        ['name' => 'Websocket', 'desc' => 'A WebSocket server written in C, built originally to learn the language and maintained through several iterations since.', 'lang' => 'C', 'url' => 'https://github.com/mortzdk/Websocket', 'forkUrl' => 'https://github.com/mortzdk/Websocket/fork', 'stars' => 206, 'forks' => 72],
        ['name' => 'jsCache', 'desc' => 'A pre-React era JavaScript library polyfilling client-side caching behaviour across browsers.', 'lang' => 'JavaScript', 'url' => 'https://github.com/mortzdk/jsCache', 'forkUrl' => 'https://github.com/mortzdk/jsCache/fork', 'stars' => 422, 'forks' => 21],
        ['name' => 'localStorage', 'desc' => 'A pre-React era JavaScript library polyfilling localStorage behaviour across browsers.', 'lang' => 'JavaScript', 'url' => 'https://github.com/mortzdk/localStorage', 'forkUrl' => 'https://github.com/mortzdk/localStorage/fork', 'stars' => 245, 'forks' => 18],
        ['name' => 'heavy-hitters', 'desc' => "Source code accompanying my master's thesis on heavy-hitter algorithms at Aarhus University.", 'lang' => '', 'url' => 'https://github.com/mortzdk/heavy-hitters', 'forkUrl' => 'https://github.com/mortzdk/heavy-hitters/fork', 'stars' => 15, 'forks' => 1],
    ];
}
