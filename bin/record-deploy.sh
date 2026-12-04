#!/bin/sh
set -eu
root="$(dirname "$0")/.."
date -u +%Y-%m-%dT%H:%M:%SZ > "$root/var/last-deployed.txt"
php "$root/bin/generate-cv-txt.php" > "$root/public/cv.txt"
php "$root/bin/generate-sitemap.php" > "$root/public/sitemap.xml"
