<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/analytics/hash.php';
require_once __DIR__ . '/../src/analytics/ua.php';
require_once __DIR__ . '/../src/analytics/db.php';
require_once __DIR__ . '/../src/analytics/log.php';

// Testable core: decodes the beacon body and forwards it to $logEvent. Never throws — a
// malformed or missing `event` is rejected cleanly via the returned ['ok' => false].
function handle_track_request(string $rawBody, string $ua, string $ip, callable $logEvent): array
{
    $decoded = json_decode($rawBody, true);

    if (!is_array($decoded) || !isset($decoded['event']) || !is_string($decoded['event'])) {
        return ['ok' => false];
    }

    $logEvent($decoded['event'], $decoded);

    return ['ok' => true];
}

// Only runs when this file is the actual HTTP entry point, not when `require`d by tests.
if (php_sapi_name() !== 'cli' && basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'track.php') {
    $rawBody = (string) file_get_contents('php://input');
    $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $salt = getenv('ANALYTICS_HASH_SALT') ?: 'dev-insecure-salt';

    $logEvent = function (string $event, array $detail) use ($ua, $ip, $salt): void {
        try {
            $pdo = analytics_pdo();
        } catch (\Throwable $e) {
            error_log('analytics: ' . $e->getMessage());

            return;
        }

        log_event($pdo, $event, [
            'path' => is_string($detail['path'] ?? null) ? $detail['path'] : '',
            'ua' => $ua,
            'ip' => $ip,
            'now' => new DateTimeImmutable(),
            'salt' => $salt,
            'detail' => json_encode($detail) ?: null,
        ]);
    };

    handle_track_request($rawBody, $ua, $ip, $logEvent);

    http_response_code(204);
}
