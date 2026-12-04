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

        // hits.path stores only the path, never the query string -- that's already the separate
        // `query` column's job, and duplicating it here would conflict with this project's stance of
        // not storing tracking-parameter-laden query strings outside their own column. Parse it out
        // the same way referrer_host/referrer_path are already parsed below.
        $rawPath = (string) $fields['path'];
        $parsedPath = parse_url($rawPath, PHP_URL_PATH);
        $path = (is_string($parsedPath) && $parsedPath !== '') ? $parsedPath : '/';

        // Several columns below are attacker/client-controlled in length (Accept-Language, User-Agent,
        // Referer headers) with no cap applied before insert. MariaDB's strict mode (STRICT_TRANS_TABLES)
        // *errors* (doesn't truncate) on an overlong VARCHAR, which would silently drop the whole row via
        // this function's own try/catch. Cap each at its column's declared width with substr() -- the
        // same pattern already used for events.detail in log_event(). This is a byte-oriented substr(),
        // not mb_substr(): the hits table's default charset is utf8mb4 (a multibyte charset), so a cut
        // can in theory land mid-codepoint, but the worst case is one trailing garbled/replacement
        // character in a field nobody reads character-by-character, which is acceptable here.
        $acceptLanguage = $fields['acceptLanguage'] !== null ? substr((string) $fields['acceptLanguage'], 0, 64) : null;
        $query = substr((string) $fields['query'], 0, 255);
        $referrerHostCapped = $referrerHost !== false && $referrerHost !== null ? substr($referrerHost, 0, 255) : null;
        $referrerPathCapped = $referrerPath !== false && $referrerPath !== null ? substr($referrerPath, 0, 255) : null;
        $uaRaw = substr($ua, 0, 512);
        $path = substr($path, 0, 255);

        $stmt = $pdo->prepare(
            'INSERT INTO hits (ts, path, query, referrer_host, referrer_path, ua_raw, browser, '
            . 'browser_version, os, device_type, accept_language, visitor_hash) '
            . 'VALUES (:ts, :path, :query, :referrer_host, :referrer_path, :ua_raw, :browser, '
            . ':browser_version, :os, :device_type, :accept_language, :visitor_hash)'
        );
        $stmt->execute([
            'ts' => $now->format('Y-m-d H:i:s'),
            'path' => $path,
            'query' => $query,
            'referrer_host' => $referrerHostCapped,
            'referrer_path' => $referrerPathCapped,
            'ua_raw' => $uaRaw,
            'browser' => $uaInfo['browser'],
            'browser_version' => $uaInfo['browser_version'],
            'os' => $uaInfo['os'],
            'device_type' => $uaInfo['device_type'],
            'accept_language' => $acceptLanguage,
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
