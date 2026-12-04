<?php
declare(strict_types=1);

// Builds the plain-text weekly analytics digest body for the half-open window [$from, $to).
function build_digest(PDO $pdo, DateTimeImmutable $from, DateTimeImmutable $to): string {
    // hits.ts/events.ts are always stored in UTC (see analytics_now_utc() in log.php), but $from/$to
    // may be constructed in the caller's local timezone (e.g. Europe/Copenhagen in production). Convert
    // to UTC before building the SQL range, or every week loses the 1-2 hours of offset as silently
    // excluded data. The human-readable header below intentionally keeps the original $from/$to as
    // given, so it still reads as the caller's own local calendar week.
    $fromStr = $from->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    $toStr = $to->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    $range = ['from' => $fromStr, 'to' => $toStr];

    $pageviews = (int) one($pdo, 'SELECT COUNT(*) FROM hits WHERE ts >= :from AND ts < :to', $range);
    $visitors = (int) one($pdo, 'SELECT COUNT(DISTINCT visitor_hash) FROM hits WHERE ts >= :from AND ts < :to', $range);

    $lines = [];
    $lines[] = "mortz.dk analytics digest: {$from->format('Y-m-d')} to {$to->format('Y-m-d')}";
    $lines[] = '';

    if ($pageviews === 0) {
        $lines[] = '0 pageviews, 0 unique visitors in this period';
        return implode("\n", $lines) . "\n";
    }

    $lines[] = "{$pageviews} pageviews, {$visitors} unique visitors";
    $lines[] = '';

    $lines[] = 'Top pages:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'path', $range, 10)));
    $lines[] = '';

    $lines[] = 'Top referrers:';
    $referrers = top_counts($pdo, 'hits', 'referrer_host', $range, 10, excludeNull: true);
    if ($referrers === []) {
        $lines[] = '  (none)';
    } else {
        $lines = array_merge($lines, format_counts($referrers));
    }
    $lines[] = '';

    $lines[] = 'Browsers:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'browser', $range, 10)));
    $lines[] = '';

    $lines[] = 'Operating systems:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'os', $range, 10)));
    $lines[] = '';

    $lines[] = 'Device types:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'device_type', $range, 10)));
    $lines[] = '';

    $lines[] = 'Events:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'events', 'event_name', $range, 10)));
    $lines[] = '';

    $lines[] = 'Timezones (from client-reported pageviews):';
    $lines = array_merge($lines, format_counts(pageview_detail_counts($pdo, 'tz', $range, 10)));
    $lines[] = '';

    $lines[] = 'Connection types (from client-reported pageviews):';
    $lines = array_merge($lines, format_counts(pageview_detail_counts($pdo, 'connection', $range, 10)));

    return implode("\n", $lines) . "\n";
}

// Runs a scalar query and returns the first column of the first row.
function one(PDO $pdo, string $sql, array $params): mixed {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

// Runs a GROUP BY <column> COUNT(*) top-N query against $table for the [$range[from], $range[to]) window.
function top_counts(PDO $pdo, string $table, string $column, array $range, int $limit, bool $excludeNull = false): array {
    $sql = "SELECT {$column} AS label, COUNT(*) AS n FROM {$table} WHERE ts >= :from AND ts < :to"
        . ($excludeNull ? " AND {$column} IS NOT NULL" : '')
        . " GROUP BY {$column} ORDER BY n DESC LIMIT {$limit}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($range);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Top-N counts of a field inside `pageview` events' JSON `detail` blob (e.g. "tz", "connection") --
// not a real column, so this decodes each row in PHP rather than a SQL GROUP BY. A row with no
// detail, invalid JSON, or a missing/non-string field is tallied under "unknown" rather than skipped,
// so a decode failure never silently drops a pageview from the total.
function pageview_detail_counts(PDO $pdo, string $field, array $range, int $limit): array {
    $stmt = $pdo->prepare(
        "SELECT detail FROM events WHERE event_name = 'pageview' AND ts >= :from AND ts < :to"
    );
    $stmt->execute($range);

    $counts = [];
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $detail) {
        $decoded = is_string($detail) ? json_decode($detail, true) : null;
        $value = is_array($decoded) && is_string($decoded[$field] ?? null) ? $decoded[$field] : 'unknown';
        $counts[$value] = ($counts[$value] ?? 0) + 1;
    }

    arsort($counts);
    $top = array_slice($counts, 0, $limit, true);

    $rows = [];
    foreach ($top as $label => $n) {
        $rows[] = ['label' => $label, 'n' => $n];
    }
    return $rows;
}

// Formats top_counts() rows as "  label: n" lines (falls back to "(none)" for a NULL label).
function format_counts(array $rows): array {
    if ($rows === []) {
        return ['  (none)'];
    }
    $lines = [];
    foreach ($rows as $row) {
        $label = $row['label'] ?? null;
        $lines[] = '  ' . ($label === null ? '(none)' : $label) . ': ' . $row['n'];
    }
    return $lines;
}
