<?php
declare(strict_types=1);

// Sends a contact form submission via $mailFn (signature matches native mail()).
// CR/LF are stripped from $name and $email first to prevent header injection.
function send_contact_mail(callable $mailFn, string $name, string $email, string $message): bool {
    $name = str_replace(["\r", "\n"], '', $name);
    $email = str_replace(["\r", "\n"], '', $email);

    $headers = "Reply-To: {$email}\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8";
    $body = "From: {$name}\n\n{$message}";

    return $mailFn('contact@mortz.dk', 'mortz.dk contact form', $body, $headers);
}
