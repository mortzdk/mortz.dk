<?php
declare(strict_types=1);

// `changefreq`/`priority` are deliberately omitted: Google's own documentation says both are
// ignored. `lastmod` is the one field Google actually uses (and only when it's kept accurate),
// which is the whole reason this is generated at deploy time instead of a hand-edited static date.
function sitemap_xml(DateTimeImmutable $now): string {
    $lastmod = $now->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d');

    return <<<XML
    <?xml version="1.0" encoding="UTF-8"?>
    <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
      <url>
        <loc>https://mortz.dk/</loc>
        <lastmod>{$lastmod}</lastmod>
      </url>
    </urlset>

    XML;
}
