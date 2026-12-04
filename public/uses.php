<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/view/helpers.php';
require_once __DIR__ . '/../src/analytics/hash.php';
require_once __DIR__ . '/../src/analytics/ua.php';
require_once __DIR__ . '/../src/analytics/db.php';
require_once __DIR__ . '/../src/analytics/log.php';

$lastDeployed = last_deployed_date();
$copyrightYear = copyright_year();

// analytics_pdo() can itself throw (e.g. DB unreachable) outside log_hit()'s own try/catch,
// so the connection attempt is guarded here too: analytics being down must never break the page.
try {
    log_hit(analytics_pdo(), [
        'path' => (string) ($_SERVER['REQUEST_URI'] ?? ''),
        'query' => (string) ($_SERVER['QUERY_STRING'] ?? ''),
        'referrer' => $_SERVER['HTTP_REFERER'] ?? null,
        'ua' => (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''),
        'acceptLanguage' => $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? null,
        'ip' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
        'now' => new DateTimeImmutable(),
        'salt' => analytics_hash_salt(),
    ]);
} catch (\Throwable $e) {
    error_log('analytics: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Uses — Morten Houmøller Nygaard</title>
<meta name="description" content="Daily-driver setup and homelab hardware for Morten Houmøller Nygaard, senior software engineer at Webbook.">
<link rel="canonical" href="https://mortz.dk/uses">
<link rel="icon" href="/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32.png?v=<?= h($lastDeployed) ?>">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/icon-192.png?v=<?= h($lastDeployed) ?>">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png?v=<?= h($lastDeployed) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Uses — Morten Houmøller Nygaard">
<meta property="og:description" content="Daily-driver setup and homelab hardware for Morten Houmøller Nygaard.">
<meta property="og:url" content="https://mortz.dk/uses">
<meta property="og:image" content="https://mortz.dk/assets/og-image.png">
<link rel="stylesheet" href="/assets/style.css?v=<?= h($lastDeployed) ?>">
</head>
<body>
<div data-theme="dark" tabindex="0" style="width:100%;min-height:100vh;box-sizing:border-box;outline:none">
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <header style="border-bottom:1px solid var(--border)">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;height:64px">
      <a href="/" style="font-weight:700;color:var(--text);font-size:16px">~/mortz<span style="color:var(--accent)">.dk</span></a>
      <a href="/" style="font-size:13px;color:var(--text-secondary)">&larr; back</a>
    </div>
  </header>

  <main id="main-content">
    <div class="container" style="padding:48px 0 80px;max-width:640px">
      <div class="prompt" style="color:var(--accent);font-size:14px;margin-bottom:12px">$ cat uses.txt</div>
      <h1 style="margin:0 0 28px;font-size:28px;color:var(--text)">Uses</h1>

      <section aria-labelledby="daily-driver-heading" style="margin-bottom:28px">
        <h2 id="daily-driver-heading" style="font-size:16px;color:var(--text);margin:0 0 8px">Daily driver</h2>
        <p style="color:var(--text-secondary);font-size:14px;line-height:1.7;margin:0">
          Ubuntu 24.04 LTS, GNOME, tmux and vim. Nothing fancy — a terminal and a browser cover most of the day.
        </p>
      </section>

      <section aria-labelledby="homelab-hw-heading" style="margin-bottom:28px">
        <h2 id="homelab-hw-heading" style="font-size:16px;color:var(--text);margin:0 0 8px">Homelab</h2>
        <p style="color:var(--text-secondary);font-size:14px;line-height:1.7;margin:0">
          The <a href="/#homelab">homelab section</a> on the main page covers the mail server and the Onion
          fuzzing rig. One more piece lives here: a genuinely ancient
          <strong style="color:var(--text)">Raspberry Pi Model B Rev 2</strong> — single-core ARMv6, 512MB of
          RAM, released back in 2012 — still earning its keep as a WireGuard VPN endpoint into my home
          network. Runs Raspbian 13 (trixie) and, somehow, keeps up fine.
        </p>
      </section>

      <section aria-labelledby="now-heading">
        <h2 id="now-heading" style="font-size:16px;color:var(--text);margin:0 0 8px">Now</h2>
        <p style="color:var(--text-secondary);font-size:14px;line-height:1.7;margin:0">
          Adding features to <a href="https://github.com/mortzdk/onion">Onion</a>, my multi-layer load
          balancer written in C, and getting it ready for an alpha release.
        </p>
      </section>
    </div>
  </main>

  <footer style="border-top:1px solid var(--border);padding:24px 0">
    <div class="container footer-row" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:6px;font-size:12px;color:var(--text-secondary)">
      <span>© <?= h((string) $copyrightYear) ?> Morten Houmøller Nygaard</span>
      <span>Last deployed <?= h($lastDeployed) ?></span>
      <span>mortz.dk</span>
    </div>
  </footer>
</div>
</body>
</html>
