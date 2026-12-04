<?php
declare(strict_types=1);

// CLI entrypoint (intended to run weekly via cron/systemd timer): emails the
// past 7 days' analytics digest to morten@mortz.dk, then purges rows older
// than the 90-day retention window from both `hits` and `events`.

require __DIR__ . '/../src/analytics/db.php';
require __DIR__ . '/../src/analytics/digest.php';

$pdo = analytics_pdo();

$to = new DateTimeImmutable();
$from = $to->modify('-7 days');

$body = build_digest($pdo, $from, $to);

$sent = mail('morten@mortz.dk', 'mortz.dk weekly analytics digest', $body);
if ($sent === false) {
    fwrite(STDERR, "analytics-digest: mail() failed to send the digest\n");
}

// 90-day row-level retention: delete anything older, regardless of whether the mail send above succeeded.
// ts is always stored in UTC; UTC_TIMESTAMP() (not NOW(), which returns the connection/session's
// timezone) keeps the purge boundary unambiguously UTC regardless of the DB session's timezone setting.
$pdo->exec('DELETE FROM hits WHERE ts < UTC_TIMESTAMP() - INTERVAL 90 DAY');
$pdo->exec('DELETE FROM events WHERE ts < UTC_TIMESTAMP() - INTERVAL 90 DAY');

// Non-zero exit on mail failure so a systemd timer's own failure tracking surfaces a persistently
// broken MTA, rather than the digest silently stopping forever with no operator-visible signal.
exit($sent === false ? 1 : 0);
