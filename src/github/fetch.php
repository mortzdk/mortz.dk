<?php
declare(strict_types=1);

// Fetches a user's public repos via $httpGet (returns the raw body, or false on failure)
// and normalizes them into the same shape repos() returns, sorted by stars descending.
function fetch_repos(callable $httpGet, string $username = 'mortzdk'): array {
    $body = $httpGet("https://api.github.com/users/{$username}/repos?sort=pushed&per_page=100");
    if ($body === false) {
        throw new RuntimeException("GitHub repo fetch failed for {$username}");
    }

    $decoded = json_decode($body, true);
    if (!is_array($decoded) || !array_is_list($decoded)) {
        throw new RuntimeException("GitHub repo response for {$username} is not a JSON array");
    }
    foreach ($decoded as $r) {
        if (!is_array($r) || !isset($r['full_name'], $r['html_url'])
            || !is_string($r['full_name']) || !is_string($r['html_url'])) {
            throw new RuntimeException("GitHub repo response for {$username} is not a JSON array");
        }
    }

    $decoded = array_values(array_filter($decoded, fn(array $r): bool => ($r['fork'] ?? false) !== true));

    usort($decoded, fn(array $a, array $b): int => (int) ($b['stargazers_count'] ?? 0) <=> (int) ($a['stargazers_count'] ?? 0));

    return array_map(function (array $r): array {
        $htmlUrl = (string) $r['html_url'];
        $name = (string) $r['full_name'];

        return [
            'name' => substr($name, strpos($name, '/') + 1),
            'desc' => (string) ($r['description'] ?? ''),
            'lang' => (string) ($r['language'] ?? ''),
            'url' => $htmlUrl,
            'forkUrl' => $htmlUrl . '/fork',
            'stars' => (int) ($r['stargazers_count'] ?? 0),
            'forks' => (int) ($r['forks_count'] ?? 0),
        ];
    }, $decoded);
}
