<?php
declare(strict_types=1);

/**
 * RFC 9116 security.txt. Expires is pinned to one year after the given
 * $now (deploy time) rather than a hardcoded date, so it never goes stale
 * as long as deploys happen at least that often — same reasoning as the
 * sitemap's lastmod being computed, not fixed.
 */
function security_txt(DateTimeImmutable $now): string {
    $expires = $now->setTimezone(new DateTimeZone('UTC'))
        ->modify('+1 year')
        ->format('Y-m-d\TH:i:s\Z');

    return <<<TXT
    Contact: mailto:contact@mortz.dk
    Expires: {$expires}
    Preferred-Languages: en, da
    Canonical: https://mortz.dk/.well-known/security.txt

    TXT;
}
