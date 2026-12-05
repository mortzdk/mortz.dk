<?php
declare(strict_types=1);

// CLI entrypoint (intended to run daily via cron/systemd timer): emails the
// past 24 hours' analytics digest to morten@mortz.dk. The 90-day retention
// purge lives only in bin/analytics-digest.php (the weekly run) -- running
// it here too would just repeat the same DELETE against an already-clean
// table, with no benefit.

require __DIR__ . '/../src/analytics/db.php';
require __DIR__ . '/../src/analytics/digest.php';

$pdo = analytics_pdo();

$to = new DateTimeImmutable();
$from = $to->modify('-1 day');

$body = build_digest($pdo, $from, $to);

$sent = mail('morten@mortz.dk', 'mortz.dk daily analytics digest', $body);
if ($sent === false) {
    fwrite(STDERR, "analytics-digest-daily: mail() failed to send the digest\n");
}

// Non-zero exit on mail failure so a systemd timer's own failure tracking surfaces a persistently
// broken MTA, rather than the digest silently stopping forever with no operator-visible signal.
exit($sent === false ? 1 : 0);
