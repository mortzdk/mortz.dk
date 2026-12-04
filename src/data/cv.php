<?php
declare(strict_types=1);

function cv_early(): array {
    return [
        ['year' => '0.–9. grade', 'kind' => 'education', 'text' => 'M.C. Holms Skole — Nykøbing Mors', 'tags' => []],
        ['year' => '10. grade', 'kind' => 'education', 'text' => 'Skyum Idrætsefterskole', 'tags' => []],
        ['year' => '2008–2011', 'kind' => 'education', 'text' => 'HHX — Nykøbing Mors', 'tags' => ['Business & commerce']],
    ];
}

function cv_rest(): array {
    return [
        ['year' => '2004–2008', 'kind' => 'job', 'text' => 'Mail Distribution Boy — flyers & advertisements', 'tags' => [], 'links' => []],
        ['year' => '2008–2011', 'kind' => 'job', 'text' => 'Errand Boy — "MR" clothing store, Nykøbing Mors', 'tags' => ['Retail', 'Customer service', 'Sales'], 'links' => []],
        ['year' => '2008–2011', 'kind' => 'activity', 'text' => 'Handball Coach — U12 (2008–2010), U16 (2010–2011)', 'tags' => [], 'links' => []],
        ['year' => '2011–2014', 'kind' => 'education', 'text' => 'BSc Computer Science — Aarhus University', 'tags' => ['Systems architecture', 'Go', 'Relational databases'], 'links' => []],
        ['year' => '2012–2014', 'kind' => 'job', 'text' => 'Student Programmer & Web Developer — Aarhus University IT', 'tags' => ['Developer tooling', 'CMS plugins'], 'links' => []],
        ['year' => '2014–2016', 'kind' => 'job', 'text' => 'Student Programmer & Web Developer — Billetten.dk / Webbook', 'tags' => ['Event platforms', 'Backend maintenance'], 'links' => []],
        ['year' => '2014–2016', 'kind' => 'education', 'text' => 'MSc Computer Science — Aarhus University', 'tags' => ['Algorithms & data structures', 'Thesis'], 'links' => [
            ['label' => 'Thesis (PDF)', 'url' => 'https://cs.au.dk/~gerth/advising/thesis/jonas-nicolai-hovmand_morten-houmoeller-nygaard.pdf'],
            ['label' => 'Source', 'url' => 'https://github.com/mortzdk/heavy-hitters'],
        ]],
        ['year' => '2014–2016', 'kind' => 'activity', 'text' => 'Board Member — DSAU (student association)', 'tags' => [], 'links' => []],
        ['year' => '2016–', 'kind' => 'job', 'text' => 'Senior Software Engineer — Webbook', 'tags' => ['B2B SaaS', 'API design', 'Stateless systems (NGINX/Redis)', 'SSO', 'Systems administration', 'Security'], 'links' => []],
    ];
}
