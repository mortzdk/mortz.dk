<?php
declare(strict_types=1);

// Salted hash of visitor identity, rotated daily by including the date.
function daily_visitor_hash(string $ip, string $ua, DateTimeImmutable $day, string $salt): string {
    return hash('sha256', $salt . '|' . $day->format('Y-m-d') . '|' . $ip . '|' . $ua);
}

// Reads ANALYTICS_HASH_SALT, or throws. There is deliberately no hardcoded fallback: this
// project's source is public, so a literal fallback salt would be public too, and a visitor
// hash computed with a known salt (just salt|day|ip|ua, with only the IP unknown) is trivially
// brute-forceable. Failing loudly here is safer than silently logging weakly-hashed hits.
function analytics_hash_salt(): string {
    $salt = getenv('ANALYTICS_HASH_SALT');
    if ($salt === false || $salt === '') {
        throw new RuntimeException('ANALYTICS_HASH_SALT is not configured');
    }

    return $salt;
}
