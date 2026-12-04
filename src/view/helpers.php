<?php
declare(strict_types=1);

const EXPERIENCE_BASE_YEAR = 2016;

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function experience_years(?DateTimeImmutable $now = null): int
{
    $now ??= new DateTimeImmutable();

    return (int) $now->format('Y') - EXPERIENCE_BASE_YEAR;
}

function copyright_year(?DateTimeImmutable $now = null): int
{
    $now ??= new DateTimeImmutable();

    return (int) $now->format('Y');
}

function last_deployed_date(string $path = __DIR__ . '/../../var/last-deployed.txt'): string
{
    if (!file_exists($path)) {
        return 'unknown';
    }

    return trim((string) file_get_contents($path));
}

function homelab_uptime_text(?string $procUptimePath = '/proc/uptime'): string
{
    $raw = $procUptimePath === null ? false : @file_get_contents($procUptimePath);
    if ($raw === false) {
        return 'mail.mortz.dk — uptime unavailable';
    }

    $seconds = (int) strtok(trim($raw), " \t\n");
    $days = intdiv($seconds, 86400);

    return "mail.mortz.dk — up {$days} days";
}
