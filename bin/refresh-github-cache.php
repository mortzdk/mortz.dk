<?php
declare(strict_types=1);

// CLI entrypoint: fetches mortzdk's public repos from GitHub and writes the
// normalized result to var/github-cache.json atomically (tmp file + rename).
// On any failure, logs to STDERR and exits non-zero without touching the
// existing cache file.

require __DIR__ . '/../src/github/fetch.php';

$httpGet = function (string $url): string|false {
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: mortzdk\r\n",
            'timeout' => 10,
        ],
    ]);

    return file_get_contents($url, false, $context);
};

try {
    $repos = fetch_repos($httpGet, 'mortzdk');
} catch (RuntimeException $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}

$cacheDir = __DIR__ . '/../var';
$cacheFile = $cacheDir . '/github-cache.json';
$tmpFile = $cacheFile . '.tmp';

$cacheDirExisted = is_dir($cacheDir);

if (!$cacheDirExisted && !mkdir($cacheDir, 0777, true) && !is_dir($cacheDir)) {
    fwrite(STDERR, "Failed to create cache directory {$cacheDir}\n");
    exit(1);
}

// Only chmod the cache directory when this script just created it. If the
// directory already existed, its permissions are whatever was set up at
// deploy time (potentially by a different owner), and we must not touch
// them here: chmod() requires owning the file (or being root), so the
// invoking user may be able to write into the directory via group
// permissions yet still get EPERM trying to chmod it.
if (!$cacheDirExisted) {
    // Don't rely on the invoking process's umask: the cache must be readable by
    // the http PHP-FPM user regardless of what umask the cron job runs under.
    if (!chmod($cacheDir, 0755)) {
        fwrite(STDERR, "Failed to chmod cache directory {$cacheDir} to 0755\n");
        exit(1);
    }
}

$json = json_encode($repos);
if ($json === false) {
    fwrite(STDERR, "Failed to encode repo list as JSON\n");
    exit(1);
}

if (file_put_contents($tmpFile, $json) === false) {
    fwrite(STDERR, "Failed to write temporary cache file {$tmpFile}\n");
    exit(1);
}

// chmod the temp file (not the final file) before rename(), since rename()
// preserves the source file's mode -- this guarantees github-cache.json
// ends up 0644 regardless of the umask that created the temp file.
if (!chmod($tmpFile, 0644)) {
    fwrite(STDERR, "Failed to chmod temporary cache file {$tmpFile} to 0644\n");
    exit(1);
}

if (!rename($tmpFile, $cacheFile)) {
    fwrite(STDERR, "Failed to rename {$tmpFile} to {$cacheFile}\n");
    exit(1);
}

echo "Wrote " . count($repos) . " repos to {$cacheFile}\n";
