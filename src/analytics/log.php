<?php
declare(strict_types=1);

// Normalizes the caller-supplied `now` to UTC so day-rotation in daily_visitor_hash()
// (and the stored `ts`) never depends on server-local timezone configuration.
function analytics_now_utc(DateTimeImmutable $now): DateTimeImmutable {
    return $now->setTimezone(new DateTimeZone('UTC'));
}

// Records a page hit. Never throws: a DB hiccup must not break page rendering.
function log_hit(PDO $pdo, array $fields): void {
    try {
        $now = analytics_now_utc($fields['now']);
        $ua = (string) $fields['ua'];
        $ip = (string) $fields['ip'];
        $salt = (string) $fields['salt'];
        $referrer = $fields['referrer'];

        $referrerHost = $referrer !== null ? parse_url($referrer, PHP_URL_HOST) : null;
        $referrerPath = $referrer !== null ? parse_url($referrer, PHP_URL_PATH) : null;
        $uaInfo = parse_user_agent($ua);
        $visitorHash = daily_visitor_hash($ip, $ua, $now, $salt);

        $stmt = $pdo->prepare(
            'INSERT INTO hits (ts, path, query, referrer_host, referrer_path, ua_raw, browser, '
            . 'browser_version, os, device_type, accept_language, visitor_hash) '
            . 'VALUES (:ts, :path, :query, :referrer_host, :referrer_path, :ua_raw, :browser, '
            . ':browser_version, :os, :device_type, :accept_language, :visitor_hash)'
        );
        $stmt->execute([
            'ts' => $now->format('Y-m-d H:i:s'),
            'path' => (string) $fields['path'],
            'query' => (string) $fields['query'],
            'referrer_host' => $referrerHost !== false ? $referrerHost : null,
            'referrer_path' => $referrerPath !== false ? $referrerPath : null,
            'ua_raw' => $ua,
            'browser' => $uaInfo['browser'],
            'browser_version' => $uaInfo['browser_version'],
            'os' => $uaInfo['os'],
            'device_type' => $uaInfo['device_type'],
            'accept_language' => $fields['acceptLanguage'],
            'visitor_hash' => $visitorHash,
        ]);
    } catch (\Throwable $e) {
        error_log('analytics: ' . $e->getMessage());
    }
}

// Records a named event. Never throws: a DB hiccup must not break page rendering.
function log_event(PDO $pdo, string $event, array $fields): void {
    try {
        $now = analytics_now_utc($fields['now']);
        $ua = (string) $fields['ua'];
        $ip = (string) $fields['ip'];
        $salt = (string) $fields['salt'];
        $visitorHash = daily_visitor_hash($ip, $ua, $now, $salt);

        $stmt = $pdo->prepare(
            'INSERT INTO events (ts, path, event_name, visitor_hash, detail) '
            . 'VALUES (:ts, :path, :event_name, :visitor_hash, :detail)'
        );
        $stmt->execute([
            'ts' => $now->format('Y-m-d H:i:s'),
            'path' => (string) $fields['path'],
            'event_name' => $event,
            'visitor_hash' => $visitorHash,
            // detail is caller-controlled (ultimately public, client-supplied JSON via /track.php) and the
            // column is a bounded VARCHAR(1024): cap it here so an oversized payload never fails the whole
            // INSERT (MariaDB's strict mode errors, not truncates, on an overlong VARCHAR).
            'detail' => isset($fields['detail']) ? substr((string) $fields['detail'], 0, 1024) : null,
        ]);
    } catch (\Throwable $e) {
        error_log('analytics: ' . $e->getMessage());
    }
}
