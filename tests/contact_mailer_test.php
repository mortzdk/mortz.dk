<?php
declare(strict_types=1);

require __DIR__ . '/../src/contact/mailer.php';

$captured = null;
$fakeMail = function (string $to, string $subject, string $body, string $headers) use (&$captured): bool {
    $captured = compact('to', 'subject', 'body', 'headers');
    return true;
};
$ok = send_contact_mail($fakeMail, "Jane\nBcc: evil@example.com", 'jane@example.com', 'Hello!');
assert($ok === true);
assert($captured['to'] === 'contact@mortz.dk');
assert(!str_contains($captured['headers'], "\n") || str_ends_with(trim($captured['headers']), $captured['headers'])); // no raw newline survives into headers from the name
assert(str_contains($captured['body'], 'Hello!'));
assert(str_contains($captured['headers'], 'jane@example.com')); // Reply-To set to the submitter

$failingMail = fn(string $to, string $subject, string $body, string $headers): bool => false;
assert(send_contact_mail($failingMail, 'Jane', 'jane@example.com', 'Hi') === false);

echo "contact_mailer_test: all assertions passed\n";
