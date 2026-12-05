# mortz.dk

Source for [mortz.dk](https://mortz.dk/) — my personal site: CV, skills,
GitHub projects, a homelab writeup, and a contact form.

This is a personal site, not a template or framework — but the code is here
if anything in it is useful to you.

## Stack

Plain PHP 8.5, no framework, no Composer, no build step. Server-rendered,
one request per page (`public/index.php`). Tests are hand-rolled `assert()`
scripts, not a test framework.

- `public/` — HTTP entry points: `index.php` (the page), `contact.php`
  (form handler), `track.php` (analytics beacon endpoint).
- `src/data/` — static content (CV, skills, homelab, GitHub repo list).
- `src/view/` — small rendering helpers.
- `src/contact/` — contact form validation + mail sending.
- `src/github/` — fetches public repos from the GitHub API for the
  projects section (cached to a file by `bin/refresh-github-cache.php`,
  refreshed on a timer — never fetched live on page load).
- `src/analytics/` — a small self-hosted, cookie-free analytics system:
  server-side hit/event logging to MariaDB, salted/daily-rotating visitor
  hashes (no IP ever stored), and plain-text email digests (daily and
  weekly) with a 90-day row-level retention purge. No third-party
  analytics, no cookies, no client-side tracking library.
- `deploy/` — reference nginx location block, systemd unit files for the
  background timers (GitHub cache refresh, daily analytics digest, weekly
  analytics digest), and a `git-hooks/post-merge` hook. These describe the
  deployment, they aren't applied automatically.
- `tests/` — one `*_test.php` file per unit, run directly with `php`.

## Deploying

The server deploys with a plain `git pull`. A `post-merge` git hook
(`deploy/git-hooks/post-merge`) then runs `bin/record-deploy.sh`
automatically, which:

- stamps `var/last-deployed.txt` with the current time — that value is
  what the `?v=` cache-busting query string on every static asset is keyed
  off, so a deploy always serves its own assets, never a browser-cached
  older version;
- regenerates `public/cv.txt` (`bin/generate-cv-txt.php`),
  `public/sitemap.xml` (`bin/generate-sitemap.php`) and `public/resume.json`
  (`bin/generate-resume-json.php`) from the same data the page itself
  renders from, so none of them can drift out of sync or go stale;
- regenerates `public/.well-known/security.txt`
  (`bin/generate-security-txt.php`) with its `Expires` field pinned to one
  year after deploy time, so it never goes stale either, as long as deploys
  happen at least that often.

All four generated files are gitignored — they're build output, not
source.

Enable the hook once per clone (git hooks live outside `.git/`'s tracked
content, so this is a one-time step, not
something `git pull` carries automatically on its own):

```sh
git config core.hooksPath deploy/git-hooks
```

## Running the tests

Most test files need no setup:

```sh
php -d zend.assertions=1 -d assert.exception=1 tests/helpers_test.php
```

A few touch a real MariaDB (`analytics_*_test.php` files that call
`log_hit()`/`log_event()`/`build_digest()` against the database) and need
`pdo_mysql` plus a database to point at:

```sh
docker run -d --name mortz-analytics-test -e MARIADB_ROOT_PASSWORD=testroot \
  -e MARIADB_DATABASE=analytics_test -p 13306:3306 mariadb:11
docker exec -i mortz-analytics-test mysql -uroot -ptestroot analytics_test \
  < src/analytics/schema.sql

ANALYTICS_TEST_DSN='mysql:host=127.0.0.1;port=13306;dbname=analytics_test' \
ANALYTICS_TEST_DB_USER=root ANALYTICS_TEST_DB_PASS=testroot \
  php -d zend.assertions=1 -d assert.exception=1 tests/analytics_log_test.php
```

To run everything:

```sh
for f in tests/*_test.php; do php -d zend.assertions=1 -d assert.exception=1 "$f"; done
```

## Configuration

The app reads these from the environment — nothing secret is hardcoded, and
there's deliberately no fallback value for the hash salt (see
`src/analytics/hash.php`):

| Variable | Purpose |
|---|---|
| `ANALYTICS_DB_DSN` | PDO DSN for the analytics database |
| `ANALYTICS_DB_USER` / `ANALYTICS_DB_PASS` | Analytics DB credentials |
| `ANALYTICS_HASH_SALT` | Salt for the daily-rotating visitor hash — required; logging is skipped (not crashed) if it's missing |

## License

MIT — see [LICENSE](LICENSE). The code is MIT-licensed; the CV/writing
content is just mine.
