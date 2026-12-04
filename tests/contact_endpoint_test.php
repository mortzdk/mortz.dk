<?php
declare(strict_types=1);

require __DIR__ . '/../src/contact/validate.php';
require __DIR__ . '/../src/contact/mailer.php';
require __DIR__ . '/../public/contact.php'; // defines handle_contact_request() but must not execute on require (guard with PHP_SAPI check)

$sentCalls = 0;
$mailFn = function (...$args) use (&$sentCalls): bool { $sentCalls++; return true; };

$bot = handle_contact_request(['name'=>'x','email'=>'x@x.com','message'=>'hi','website'=>'spam'], $mailFn);
assert($bot['sent'] === false && $sentCalls === 0);

$good = handle_contact_request(['name'=>'Jane','email'=>'jane@example.com','message'=>'Hi','website'=>''], $mailFn);
assert($good['ok'] === true && $good['sent'] === true && $sentCalls === 1);

$failMailFn = fn(...$args): bool => false;
$failed = handle_contact_request(['name'=>'Jane','email'=>'jane@example.com','message'=>'Hi','website'=>''], $failMailFn);
assert($failed['ok'] === true && $failed['sent'] === false); // validated fine, but delivery failed

echo "contact_endpoint_test: all assertions passed\n";
