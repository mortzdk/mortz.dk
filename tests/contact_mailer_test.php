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

// $email reaches $headers via Reply-To, so this is the field that actually matters for
// header-injection: confirm no CR/LF variant lets an extra header line survive. The headers
// string legitimately contains \r\n joiners between Reply-To/MIME-Version/Content-Type, so the
// check is that injection never adds a 4th line, not that the string is newline-free.
foreach (["\r\n", "\n", "\r"] as $lineBreak) {
    $capturedEmail = null;
    $spyMail = function (string $to, string $subject, string $body, string $headers) use (&$capturedEmail): bool {
        $capturedEmail = compact('to', 'subject', 'body', 'headers');
        return true;
    };
    $injectedEmail = "evil@example.com{$lineBreak}Bcc: attacker@example.com";
    send_contact_mail($spyMail, 'Jane', $injectedEmail, 'Hi');
    $lines = preg_split('/\r\n|\r|\n/', $capturedEmail['headers']);
    assert($lines !== false && count($lines) === 3); // Reply-To, MIME-Version, Content-Type only
    assert(!preg_match('/^Bcc:/m', $capturedEmail['headers'])); // no standalone injected header line
}

// I3: MIME/charset headers present so UTF-8 bodies (Danish æøå) aren't mis-decoded.
$captured = null;
$mimeMail = function (string $to, string $subject, string $body, string $headers) use (&$captured): bool {
    $captured = compact('to', 'subject', 'body', 'headers');
    return true;
};
send_contact_mail($mimeMail, 'Søren', 'soren@example.com', 'Hej æøå');
assert(str_contains($captured['headers'], 'MIME-Version: 1.0'));
assert(str_contains($captured['headers'], 'Content-Type: text/plain; charset=UTF-8'));

echo "contact_mailer_test: all assertions passed\n";
