<?php
declare(strict_types=1);

require __DIR__ . '/../src/contact/validate.php';

$bot = validate_submission(['name' => 'x', 'email' => 'x@x.com', 'message' => 'hi', 'website' => 'http://spam.example']);
assert($bot['isBot'] === true);
assert($bot['ok'] === false);

$missing = validate_submission(['name' => '', 'email' => '', 'message' => '', 'website' => '']);
assert($missing['ok'] === false);
assert(isset($missing['errors']['name'], $missing['errors']['email'], $missing['errors']['message']));

$badEmail = validate_submission(['name' => 'Jane', 'email' => 'not-an-email', 'message' => 'hi', 'website' => '']);
assert($badEmail['ok'] === false && isset($badEmail['errors']['email']));

$good = validate_submission(['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Hello!', 'website' => '']);
assert($good['ok'] === true && $good['errors'] === []);

// M2: array-shaped fields (e.g. name[]=x) must fail cleanly, not warn or reach string code paths.
$arrayName = validate_submission(['name' => ['x'], 'email' => 'jane@example.com', 'message' => 'Hi', 'website' => '']);
assert($arrayName['ok'] === false && isset($arrayName['errors']['name']));

$arrayEmail = validate_submission(['name' => 'Jane', 'email' => ['x'], 'message' => 'Hi', 'website' => '']);
assert($arrayEmail['ok'] === false && isset($arrayEmail['errors']['email']));

$arrayMessage = validate_submission(['name' => 'Jane', 'email' => 'jane@example.com', 'message' => ['x'], 'website' => '']);
assert($arrayMessage['ok'] === false && isset($arrayMessage['errors']['message']));

$arrayWebsite = validate_submission(['name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Hi', 'website' => ['x']]);
assert($arrayWebsite['isBot'] === false); // non-string honeypot treated as empty, not as a bot trip
assert($arrayWebsite['ok'] === true);

echo "contact_validate_test: all assertions passed\n";
