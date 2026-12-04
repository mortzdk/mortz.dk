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

function homelab_fuzzer_status(?callable $psLookup = null): string
{
    $psLookup ??= static fn (): string => (string) @shell_exec(
        "pgrep -af '/home/morten/onion-fuzz/bin/fuzz_' 2>/dev/null"
    );

    $output = (string) $psLookup();
    foreach (explode("\n", $output) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }

        [, $binaryPath] = array_pad(explode(' ', $line, 3), 2, '');
        $binary = basename((string) $binaryPath);
        if (str_starts_with($binary, 'fuzz_')) {
            return 'running fuzzer: ' . substr($binary, strlen('fuzz_'));
        }
    }

    return 'fuzzer — idle';
}
