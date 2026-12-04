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

    // No allow-list/sanitization here previously let a client-controlled event name or free-text
    // detail field (tz, connection, viewport, dpr, lang, ...) carry embedded control characters —
    // including a literal \n inside a JSON string — straight through to storage. The weekly digest
    // later prints these raw as plain-text lines (format_counts() in src/analytics/digest.php), so an
    // embedded newline could fabricate fake extra lines/sections in the email. Reject anything but a
    // simple event name, and strip control characters from every string value before it's stored.
    // The D modifier (PCRE_DOLLAR_ENDONLY) is required: without it, `$` matches before a single
    // trailing newline at the end of the subject, not only at the true end of string — letting
    // "pageview\n" pass this check and carry an unsanitized newline into event_name/the digest.
    if (!preg_match('/^[a-z][a-z0-9_]{0,63}$/D', $decoded['event'])) {
        return ['ok' => false];
    }

    $logEvent($decoded['event'], sanitize_detail($decoded));

    return ['ok' => true];
}

// Strips control characters (byte < 0x20, which includes \r and \n) from every string value in the
// decoded detail body and caps each string's length at 128 bytes. Applied recursively one level deep —
// the detail blob here is a flat associative array of scalars, but a nested array/object is sanitized
// defensively too rather than skipped outright.
function sanitize_detail(array $decoded): array
{
    $sanitized = [];
    foreach ($decoded as $key => $value) {
        if (is_string($value)) {
            $sanitized[$key] = substr((string) preg_replace('/[\x00-\x1F]/', '', $value), 0, 128);
        } elseif (is_array($value)) {
            $sanitized[$key] = sanitize_detail($value);
        } else {
            $sanitized[$key] = $value;
        }
    }
    return $sanitized;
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
