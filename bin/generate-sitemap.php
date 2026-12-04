<?php
declare(strict_types=1);

// Regenerates public/sitemap.xml with today's date, so <lastmod> never goes stale from being
// hand-edited once and forgotten. Run on every deploy (see bin/record-deploy.sh).

require __DIR__ . '/../src/view/sitemap_xml.php';

echo sitemap_xml(new DateTimeImmutable());
