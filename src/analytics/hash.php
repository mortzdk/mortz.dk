<?php
declare(strict_types=1);

// Salted hash of visitor identity, rotated daily by including the date.
function daily_visitor_hash(string $ip, string $ua, DateTimeImmutable $day, string $salt): string {
    return hash('sha256', $salt . '|' . $day->format('Y-m-d') . '|' . $ip . '|' . $ua);
}
