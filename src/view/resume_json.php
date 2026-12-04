<?php
declare(strict_types=1);

/**
 * JSON Resume (https://jsonresume.org/schema/) built from the same cv.php /
 * skills.php data the page itself renders, so it can't drift out of sync.
 * cv.php's 'text' field is consistently "<role/area> — <org/institution>";
 * entries without that separator (e.g. a bare school name) fall back to the
 * whole string as the org/institution with no area/position.
 */
function resume_json(array $cvEarly, array $cvRest, array $skills, int $experienceYears): string {
    $parseYears = static function (string $yearText): array {
        preg_match_all('/\d{4}/', $yearText, $m);
        $found = $m[0];
        return match (count($found)) {
            0 => [null, null],
            1 => [$found[0], str_ends_with($yearText, '–') ? null : $found[0]],
            default => [$found[0], $found[1]],
        };
    };

    $splitText = static function (string $text): array {
        $parts = explode(' — ', $text, 2);
        return count($parts) === 2 ? $parts : [$text, null];
    };

    $dropNulls = static fn (array $a): array => array_filter($a, static fn ($v) => $v !== null);

    $work = [];
    $education = [];
    $volunteer = [];

    foreach ([...$cvEarly, ...$cvRest] as $c) {
        [$start, $end] = $parseYears((string) $c['year']);
        [$left, $right] = $splitText((string) $c['text']);
        $highlights = !empty($c['tags']) ? $c['tags'] : null;

        if ($c['kind'] === 'education') {
            $education[] = $dropNulls([
                'institution' => $right ?? $left,
                'area' => $right !== null ? $left : null,
                'startDate' => $start,
                'endDate' => $end,
            ]);
            continue;
        }

        if ($c['kind'] === 'activity') {
            $volunteer[] = $dropNulls([
                'organization' => $right ?? $left,
                'position' => $right !== null ? $left : null,
                'startDate' => $start,
                'endDate' => $end,
            ]);
            continue;
        }

        $work[] = $dropNulls([
            'name' => $right ?? $left,
            'position' => $right !== null ? $left : null,
            'startDate' => $start,
            'endDate' => $end,
            'highlights' => $highlights,
        ]);
    }

    $resume = [
        'basics' => [
            'name' => 'Morten Houmøller Nygaard',
            'label' => 'Senior Software Engineer @ Webbook',
            'email' => 'contact@mortz.dk',
            'url' => 'https://mortz.dk/',
            'summary' => "Senior software engineer with {$experienceYears}+ years building backend systems, with a growing focus on systems administration and security.",
            'profiles' => [
                ['network' => 'GitHub', 'url' => 'https://github.com/mortzdk/'],
                ['network' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/morten-n-01a124b6/'],
                ['network' => 'Hacker News', 'url' => 'https://news.ycombinator.com/user?id=mortz'],
            ],
        ],
        'work' => $work,
        'education' => $education,
        'volunteer' => $volunteer,
        'skills' => array_map(static fn (string $s): array => ['name' => $s], $skills),
    ];

    return json_encode($resume, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
}
