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

// M2: array-shaped POST fields must not reach send_contact_mail or warn.
$arrayPost = handle_contact_request(['name'=>['x'],'email'=>'jane@example.com','message'=>'Hi','website'=>''], $mailFn);
assert($arrayPost['ok'] === false && isset($arrayPost['errors']['name']));

// M1/M3: the real HTTP-handling branch (not exercised under CLI SAPI, see guard above) must
// reject non-POST methods with a 303 redirect to /#contact, and report delivery failure as a
// 500 (application error), not a 502 (upstream-gateway error). Asserted against the source
// directly since this branch only runs under a real web SAPI.
$contactPhpSource = file_get_contents(__DIR__ . '/../public/contact.php');
assert($contactPhpSource !== false);
assert(str_contains($contactPhpSource, "\$_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'"));
assert(str_contains($contactPhpSource, 'http_response_code(303)'));
assert(str_contains($contactPhpSource, "header('Location: /#contact')"));
assert(str_contains($contactPhpSource, 'http_response_code(500)'));
assert(!str_contains($contactPhpSource, 'http_response_code(502)'));

echo "contact_endpoint_test: all assertions passed\n";
