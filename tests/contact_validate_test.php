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

echo "contact_validate_test: all assertions passed\n";
