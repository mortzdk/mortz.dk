<?php
declare(strict_types=1);

// Builds the plain-text weekly analytics digest body for the half-open window [$from, $to).
function build_digest(PDO $pdo, DateTimeImmutable $from, DateTimeImmutable $to): string {
    $fromStr = $from->format('Y-m-d H:i:s');
    $toStr = $to->format('Y-m-d H:i:s');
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
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'path', $range, 10), 'path'));
    $lines[] = '';

    $lines[] = 'Top referrers:';
    $referrers = top_counts($pdo, 'hits', 'referrer_host', $range, 10, excludeNull: true);
    if ($referrers === []) {
        $lines[] = '  (none)';
    } else {
        $lines = array_merge($lines, format_counts($referrers, 'referrer_host'));
    }
    $lines[] = '';

    $lines[] = 'Browsers:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'browser', $range, 10), 'browser'));
    $lines[] = '';

    $lines[] = 'Operating systems:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'os', $range, 10), 'os'));
    $lines[] = '';

    $lines[] = 'Device types:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'hits', 'device_type', $range, 10), 'device_type'));
    $lines[] = '';

    $lines[] = 'Events:';
    $lines = array_merge($lines, format_counts(top_counts($pdo, 'events', 'event_name', $range, 10), 'event_name'));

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

// Formats top_counts() rows as "  label: n" lines (falls back to "(none)" for a NULL label).
function format_counts(array $rows, string $labelName): array {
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
