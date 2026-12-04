<?php
declare(strict_types=1);

// Plain-text CV, same content/format as the former client-side (JS Blob) download --
// now generated server-side so it exists as a real, crawlable /cv.txt file.
function cv_text(array $cvEarly, array $cvRest, array $skills): string {
    $lines = [
        'MORTEN HOUMØLLER NYGAARD',
        'Senior Software Engineer @ Webbook',
        'https://mortz.dk  |  https://github.com/mortzdk/  |  https://www.linkedin.com/in/morten-n-01a124b6/',
        '',
        'TIMELINE',
        '--------',
    ];

    foreach ([...$cvEarly, ...$cvRest] as $c) {
        // mb_str_pad, not str_pad: year ranges contain an en dash (multi-byte in UTF-8), and
        // str_pad counts bytes, not display characters -- it would misalign every column here.
        $lines[] = mb_str_pad((string) $c['year'], 14) . ' [' . $c['kind'] . '] ' . $c['text'];
        if (!empty($c['tags'])) {
            $lines[] = mb_str_pad('', 14) . ' ' . implode(', ', $c['tags']);
        }
    }

    $lines[] = '';
    $lines[] = 'SKILLS';
    $lines[] = '------';
    $lines[] = implode(', ', $skills);

    return implode("\n", $lines) . "\n";
}
