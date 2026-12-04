<?php
declare(strict_types=1);

require __DIR__ . '/../src/view/resume_json.php';

$cvEarly = [
    ['year' => '10. grade', 'kind' => 'education', 'text' => 'No Separator School', 'tags' => []],
    ['year' => '2008–2011', 'kind' => 'education', 'text' => 'HHX — Nykøbing Mors', 'tags' => ['Business & commerce']],
];
$cvRest = [
    ['year' => '2016–', 'kind' => 'job', 'text' => 'Senior Software Engineer — Webbook', 'tags' => ['API design'], 'links' => []],
    ['year' => '2014–2016', 'kind' => 'activity', 'text' => 'Board Member — DSAU', 'tags' => [], 'links' => []],
];
$skills = ['PHP', 'Go'];

$json = resume_json($cvEarly, $cvRest, $skills, 10);
$decoded = json_decode($json, true);
assert(json_last_error() === JSON_ERROR_NONE); // valid JSON

assert($decoded['basics']['name'] === 'Morten Houmøller Nygaard');
assert($decoded['basics']['email'] === 'contact@mortz.dk');
assert(str_contains($decoded['basics']['summary'], '10+ years'));

// Entry with no " — " separator: whole text becomes the institution, no area.
assert($decoded['education'][0]['institution'] === 'No Separator School');
assert(!isset($decoded['education'][0]['area']));

// Entry with the separator: area is the left side, institution the right.
assert($decoded['education'][1]['area'] === 'HHX');
assert($decoded['education'][1]['institution'] === 'Nykøbing Mors');
assert($decoded['education'][1]['startDate'] === '2008');
assert($decoded['education'][1]['endDate'] === '2011');

// An open-ended year ("2016–") must produce a startDate with no endDate, not "2016" for both.
assert($decoded['work'][0]['position'] === 'Senior Software Engineer');
assert($decoded['work'][0]['name'] === 'Webbook');
assert($decoded['work'][0]['startDate'] === '2016');
assert(!isset($decoded['work'][0]['endDate']));
assert($decoded['work'][0]['highlights'] === ['API design']);

// 'activity' kind goes to volunteer, not work.
assert(!isset($decoded['work'][1]));
assert($decoded['volunteer'][0]['organization'] === 'DSAU');
assert($decoded['volunteer'][0]['position'] === 'Board Member');

assert($decoded['skills'] === [['name' => 'PHP'], ['name' => 'Go']]);

echo "resume_json_test: all assertions passed\n";
