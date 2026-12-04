<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/view/helpers.php';
require_once __DIR__ . '/../src/data/cv.php';
require_once __DIR__ . '/../src/data/skills.php';
require_once __DIR__ . '/../src/data/homelab.php';
require_once __DIR__ . '/../src/data/repos.php';
require_once __DIR__ . '/../src/analytics/hash.php';
require_once __DIR__ . '/../src/analytics/ua.php';
require_once __DIR__ . '/../src/analytics/db.php';
require_once __DIR__ . '/../src/analytics/log.php';

$experienceYears = experience_years();
$copyrightYear = copyright_year();
$lastDeployed = last_deployed_date();
$uptimeText = homelab_uptime_text();
$fuzzerStatus = homelab_fuzzer_status();
$contactValues = $contactValues ?? ['name' => '', 'email' => '', 'message' => ''];
$contactErrors = $contactErrors ?? [];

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
<title>Morten Houmøller Nygaard — Senior Software Engineer at Webbook</title>
<meta name="description" content="Senior software engineer at Webbook, working in Go, PHP, C and Nginx. CV, open-source projects, and a self-hosted mail server homelab.">
<link rel="canonical" href="https://mortz.dk/">
<link rel="icon" href="/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32.png?v=<?= h($lastDeployed) ?>">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/icon-192.png?v=<?= h($lastDeployed) ?>">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png?v=<?= h($lastDeployed) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Morten Houmøller Nygaard — Senior Software Engineer at Webbook">
<meta property="og:description" content="Senior software engineer at Webbook, working in Go, PHP, C and Nginx. CV, open-source projects, and a self-hosted mail server homelab.">
<meta property="og:url" content="https://mortz.dk/">
<meta property="og:image" content="https://mortz.dk/assets/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Morten Houmøller Nygaard — Senior Software Engineer at Webbook">
<meta name="twitter:description" content="Senior software engineer at Webbook, working in Go, PHP, C and Nginx. CV, open-source projects, and a self-hosted mail server homelab.">
<meta name="twitter:image" content="https://mortz.dk/assets/og-image.png">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Morten Houmøller Nygaard",
  "url": "https://mortz.dk/",
  "jobTitle": "Senior Software Engineer",
  "worksFor": {"@type": "Organization", "name": "Webbook", "url": "https://webbook.dk/"},
  "alumniOf": {"@type": "CollegeOrUniversity", "name": "Aarhus University"},
  "sameAs": [
    "https://github.com/mortzdk/",
    "https://www.linkedin.com/in/morten-n-01a124b6/",
    "https://news.ycombinator.com/user?id=mortz"
  ]
}
</script>
<link rel="stylesheet" href="/assets/style.css?v=<?= h($lastDeployed) ?>">
</head>
<body>
<div data-theme="dark" tabindex="0" style="width:100%;min-height:100vh;box-sizing:border-box;outline:none">
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <div aria-live="polite" aria-atomic="true" class="visually-hidden" id="theme-announcement">Dark mode enabled</div>
  <header style="border-bottom:1px solid var(--border);position:sticky;top:0;background:var(--bg);z-index:10">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;height:64px">
      <a href="#top" style="font-weight:700;color:var(--text);font-size:16px">~/mortz<span style="color:var(--accent)">.dk</span></a>
      <div style="display:flex;align-items:center;gap:12px">
        <nav class="nav-links" id="site-nav">
          <a href="#bio">bio</a>
          <a href="#skills">skills</a>
          <a href="#cv">cv</a>
          <a href="#projects">projects</a>
          <a href="#homelab">homelab</a>
          <a href="/uses">uses</a>
          <a href="#contact">contact</a>
        </nav>
        <button id="theme-toggle" aria-label="Toggle light and dark mode" style="display:flex;align-items:center;gap:6px;background:transparent;border:1px solid var(--border);border-radius:6px;padding:6px 10px;color:var(--text);cursor:pointer;font-family:inherit;font-size:12px">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/></svg>
        </button>
        <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="site-nav">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main-content">
  <span id="top" class="anchor-mark" aria-hidden="true"></span>
  <section class="hero" style="padding:96px 0 64px">
    <div class="container">
      <div class="prompt" style="color:var(--accent);font-size:14px;margin-bottom:12px">$ whoami</div>
      <h1 class="hero-title" style="margin:0 0 8px;font-size:40px;line-height:1.2;color:var(--text)">Morten Houmøller Nygaard</h1>
      <div style="margin:0 0 20px;font-size:17px;color:var(--amber)">Senior Software Engineer @ Webbook</div>
      <div style="margin:0 0 20px;font-size:13px;color:var(--text-secondary)"><?= h((string) $experienceYears) ?>+ years of professional software engineering experience</div>
      <span id="bio" class="anchor-mark" aria-hidden="true"></span>
      <p style="margin:0 0 24px;font-size:16px;line-height:1.7;color:var(--text-secondary);max-width:620px">
        I build backend systems — these days with a growing focus on systems administration and
        security. I'm a daily user of AI (Claude, Gemini, Mistral) for both work and personal tasks.
        Since the 2026/2027 season I've been coaching my two kids' handball teams (U5/U6 and
        U7/U8), and I plan on sticking with it. In my spare time I enjoy working on my open source projects. I'm also a sports fan
        through and through — football, handball and padel, and I'll happily watch just about
        anything — though a second ACL operation has retired me from football and handball, so
        these days it's padel when I get the chance. I also enjoy playing chess, and I'm an eager Hacker News reader.
      </p>
      <div class="no-print" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px">
        <a href="https://github.com/mortzdk/" rel="me" style="padding:8px 16px;border:1px solid var(--border);border-radius:6px;color:var(--text)">GitHub</a>
        <a href="https://www.linkedin.com/in/morten-n-01a124b6/" rel="me" style="padding:8px 16px;border:1px solid var(--border);border-radius:6px;color:var(--text)">LinkedIn</a>
        <a href="https://news.ycombinator.com/user?id=mortz" rel="me" style="padding:8px 16px;border:1px solid var(--border);border-radius:6px;color:var(--text)">Hacker News</a>
      </div>
      <div class="prompt" style="color:var(--text-secondary);font-size:13px;margin-bottom:4px">$ cat now.txt</div>
      <p style="margin:0;font-size:14px;color:var(--text-secondary);max-width:620px">
        Adding features to <a href="https://github.com/mortzdk/onion">Onion</a>, my multi-layer load balancer written in C, and getting it ready for an alpha release.
      </p>
    </div>
  </section>

  <span id="cv" class="anchor-mark" aria-hidden="true"></span>
  <section aria-labelledby="cv-heading" style="padding:32px 0 64px">
    <div class="container">
      <h2 class="visually-hidden" id="cv-heading">Curriculum vitae</h2>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px">
        <div class="prompt" style="color:var(--text-secondary);font-size:13px">$ cat cv.txt</div>
        <a class="no-print" id="cv-download" href="/cv.txt" download style="font-size:12px;padding:5px 12px;border:1px solid var(--border);border-radius:6px;color:var(--text);background:transparent;cursor:pointer;font-family:inherit">↓ download cv.txt</a>
      </div>
      <ol style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px">
        <li style="position:relative;margin-top:28px">
          <div class="thread-label" style="position:absolute;right:0;top:-24px;font-size:11px;color:var(--thread);white-space:nowrap">↓ Self-taught programming — PHP, HTML, JavaScript, CSS</div>
          <div class="thread-line" style="position:absolute;right:-16px;top:4px;bottom:4px;width:2px;background:var(--thread);border-radius:1px"></div>
          <div class="thread-arrow" style="position:absolute;right:-14px;top:50%;transform:translateY(-50%);width:0;height:0;border-top:6px solid transparent;border-bottom:6px solid transparent;border-right:8px solid var(--thread)"></div>
          <ol style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px">
            <?php foreach (cv_early() as $c): $kind = h($c['kind']); ?>
            <li class="card cv-row kind-<?= $kind ?>" style="display:flex;gap:16px;align-items:flex-start">
              <span style="color:var(--amber);font-size:13px;flex-shrink:0;min-width:84px"><?= h($c['year']) ?></span>
              <div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px">
                  <div style="font-size:14px;color:var(--text);line-height:1.6"><?= h($c['text']) ?></div>
                  <span class="kind-badge kind-<?= $kind ?>"><?= $kind ?></span>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                  <?php foreach ($c['tags'] as $t): ?>
                  <span class="tag"><?= h($t) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>
            </li>
            <?php endforeach; ?>
          </ol>
        </li>
        <?php foreach (cv_rest() as $c): $kind = h($c['kind']); ?>
        <li class="card cv-row kind-<?= $kind ?>" style="display:flex;gap:16px;align-items:flex-start">
          <span style="color:var(--amber);font-size:13px;flex-shrink:0;min-width:84px"><?= h($c['year']) ?></span>
          <div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px">
              <div style="font-size:14px;color:var(--text);line-height:1.6"><?= h($c['text']) ?></div>
              <span class="kind-badge kind-<?= $kind ?>"><?= $kind ?></span>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <?php foreach ($c['tags'] as $t): ?>
              <span class="tag"><?= h($t) ?></span>
              <?php endforeach; ?>
            </div>
            <?php if (!empty($c['links'])): ?>
            <div style="display:flex;gap:16px;margin-top:8px">
              <?php foreach ($c['links'] as $l): ?>
              <a href="<?= h($l['url']) ?>" style="font-size:12px"><?= h($l['label']) ?></a>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <span id="skills" class="anchor-mark" aria-hidden="true"></span>
  <section aria-labelledby="skills-heading" style="padding:32px 0 64px">
    <div class="container">
      <h2 class="visually-hidden" id="skills-heading">Skills</h2>
      <div class="prompt" style="color:var(--text-secondary);font-size:13px;margin-bottom:12px">$ cat skills.txt</div>
      <ul style="display:flex;gap:8px;flex-wrap:wrap;list-style:none;margin:0;padding:0">
        <?php foreach (skills() as $s): ?>
        <li class="tag"><?= h($s) ?></li>
        <?php endforeach; ?>
      </ul>
      <div style="margin-top:20px;display:flex;flex-direction:column;gap:12px;max-width:640px">
        <?php foreach (skill_notes() as $s): ?>
        <div style="font-size:14px;line-height:1.7">
          <span style="color:var(--accent);font-weight:600"><?= h($s['name']) ?></span>
          <span style="color:var(--text-secondary)"> — <?= h($s['comment']) ?></span>
          <div style="display:flex;gap:14px;margin-top:4px">
            <?php foreach ($s['links'] as $l): ?>
            <a href="<?= h($l['url']) ?>" style="font-size:12px"><?= h($l['label']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <span id="projects" class="anchor-mark" aria-hidden="true"></span>
  <section aria-labelledby="projects-heading" style="padding:32px 0 64px">
    <div class="container">
      <h2 class="visually-hidden" id="projects-heading">Projects</h2>
      <div class="prompt" style="color:var(--text-secondary);font-size:13px;margin-bottom:8px">$ ls ~/github --sort=stars</div>
      <div style="color:var(--text-secondary);font-size:12px;margin-bottom:16px">Live from the GitHub API, refreshed every few hours. Fork links go straight to GitHub.</div>
      <div class="scrollbox" style="display:flex;flex-direction:column;gap:12px;max-height:420px;overflow-y:auto;padding-right:8px">
        <?php foreach (repos() as $r): ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:8px">
            <h3 style="margin:0;font-size:16px;font-weight:600;color:var(--text)"><?= h($r['name']) ?></h3>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
              <a href="<?= h($r['url'] . '/stargazers') ?>" aria-label="<?= (int) $r['stars'] ?> stars" style="display:inline-flex;align-items:center;gap:4px;font-size:11px;color:var(--text-secondary)">
                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.27 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                <?= (int) $r['stars'] ?>
              </a>
              <span aria-label="<?= (int) $r['forks'] ?> forks" style="display:inline-flex;align-items:center;gap:4px;font-size:11px;color:var(--text-secondary)">
                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>
                <?= (int) $r['forks'] ?>
              </span>
              <?php if ($r['lang'] !== ''): ?>
              <span class="tag" style="padding:3px 9px;font-size:11px"><?= h($r['lang']) ?></span>
              <?php endif; ?>
            </div>
          </div>
          <p style="margin:8px 0 12px;color:var(--text-secondary);font-size:14px;line-height:1.6"><?= h($r['desc']) ?></p>
          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="<?= h($r['url']) ?>" style="font-size:12px;padding:5px 12px;border:1px solid var(--border);border-radius:6px;color:var(--text)">Visit →</a>
            <a href="<?= h($r['forkUrl']) ?>" style="font-size:12px;padding:5px 12px;border:1px solid var(--border);border-radius:6px;color:var(--text)">Fork</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="margin-top:14px">
        <a href="https://github.com/mortzdk/" style="font-size:13px">See all repositories on GitHub →</a>
      </div>
    </div>
  </section>

  <span id="homelab" class="anchor-mark" aria-hidden="true"></span>
  <section aria-labelledby="homelab-heading" style="padding:32px 0 64px">
    <div class="container">
      <h2 class="visually-hidden" id="homelab-heading">Homelab</h2>
      <div class="prompt" style="color:var(--text-secondary);font-size:13px;margin-bottom:16px">$ systemctl status homelab</div>
      <?php
      $homelabStatus = [
          'Self-hosted mail server' => ['text' => $uptimeText, 'ok' => str_starts_with($uptimeText, 'mail.mortz.dk — up')],
          'Onion project fuzzer' => ['text' => $fuzzerStatus, 'ok' => str_starts_with($fuzzerStatus, 'running')],
      ];
      ?>
      <div style="display:flex;flex-direction:column;gap:12px">
        <?php foreach (homelab() as $hl): ?>
        <div class="card">
          <h3 style="margin:0 0 8px;font-size:16px;color:var(--text)"><?= h($hl['title']) ?></h3>
          <p style="margin:0;color:var(--text-secondary);font-size:14px;line-height:1.7"><?= h($hl['desc']) ?></p>
          <?php if (!empty($hl['links'])): ?>
          <div style="display:flex;gap:14px;margin-top:8px">
            <?php foreach ($hl['links'] as $l): ?>
            <a href="<?= h($l['url']) ?>" style="font-size:12px"><?= h($l['label']) ?></a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          <?php if (isset($homelabStatus[$hl['title']])): $st = $homelabStatus[$hl['title']]; ?>
          <div style="display:flex;align-items:center;gap:8px;margin-top:12px;font-size:13px;color:var(--text-secondary)">
            <span aria-hidden="true" style="width:8px;height:8px;border-radius:50%;display:inline-block;background:<?= $st['ok'] ? 'var(--accent)' : 'var(--text-secondary)' ?>"></span>
            <span><?= h($st['text']) ?></span>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <span id="contact" class="anchor-mark" aria-hidden="true"></span>
  <section aria-labelledby="contact-heading" style="padding:32px 0 80px">
    <div class="container">
      <h2 class="visually-hidden" id="contact-heading">Contact</h2>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px">
        <div class="prompt" style="color:var(--text-secondary);font-size:13px">$ mail <a href="mailto:contact@mortz.dk">contact@mortz.dk</a></div>
        <button class="no-print" id="copy-email" style="font-size:12px;padding:5px 12px;border:1px solid var(--border);border-radius:6px;color:var(--text);background:transparent;cursor:pointer;font-family:inherit">copy email</button>
      </div>
      <form class="no-print" method="post" action="/contact.php#contact" style="display:flex;flex-direction:column;gap:14px;max-width:480px">
        <?php if (isset($contactErrors['_general'])): ?>
        <p role="alert" style="color:var(--act);font-size:13px;margin:0"><?= h($contactErrors['_general']) ?></p>
        <?php endif; ?>
        <div class="visually-hidden" aria-hidden="true">
          <input name="website" tabindex="-1" autocomplete="off">
        </div>
        <div style="display:flex;flex-direction:column;gap:6px">
          <label for="t-name" style="font-size:12px;color:var(--text-secondary)">name</label>
          <input id="t-name" name="name" type="text" value="<?= h($contactValues['name']) ?>" style="width:100%;box-sizing:border-box;padding:10px 12px;background:var(--card-bg);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:inherit">
          <?php if (isset($contactErrors['name'])): ?>
          <span role="alert" style="font-size:12px;color:var(--act)"><?= h($contactErrors['name']) ?></span>
          <?php endif; ?>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px">
          <label for="t-email" style="font-size:12px;color:var(--text-secondary)">email</label>
          <input id="t-email" name="email" type="email" value="<?= h($contactValues['email']) ?>" style="width:100%;box-sizing:border-box;padding:10px 12px;background:var(--card-bg);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:inherit">
          <?php if (isset($contactErrors['email'])): ?>
          <span role="alert" style="font-size:12px;color:var(--act)"><?= h($contactErrors['email']) ?></span>
          <?php endif; ?>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px">
          <label for="t-msg" style="font-size:12px;color:var(--text-secondary)">message</label>
          <textarea id="t-msg" name="message" rows="4" style="width:100%;box-sizing:border-box;padding:10px 12px;background:var(--card-bg);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:inherit;resize:vertical"><?= h($contactValues['message']) ?></textarea>
          <?php if (isset($contactErrors['message'])): ?>
          <span role="alert" style="font-size:12px;color:var(--act)"><?= h($contactErrors['message']) ?></span>
          <?php endif; ?>
        </div>
        <button type="submit" style="align-self:flex-start;padding:10px 20px;background:var(--accent);border:none;border-radius:6px;color:var(--btn-text);font-weight:700;font-family:inherit;cursor:pointer">send</button>
      </form>
    </div>
  </section>
  </main>

  <footer style="border-top:1px solid var(--border);padding:24px 0">
    <div class="container footer-row" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:6px;font-size:12px;color:var(--text-secondary)">
      <span>© <?= h((string) $copyrightYear) ?> Morten Houmøller Nygaard</span>
      <span>Last deployed <?= h($lastDeployed) ?></span>
      <span>mortz.dk</span>
    </div>
  </footer>
</div>
<script src="/assets/site.js?v=<?= h($lastDeployed) ?>" defer></script>
<script src="/assets/analytics.js?v=<?= h($lastDeployed) ?>" defer></script>
</body>
</html>
