<?php
declare(strict_types=1);

// Validates a contact form submission. A non-empty honeypot ('website') marks it as a bot and short-circuits.
function validate_submission(array $post): array {
    $name = trim((string) ($post['name'] ?? ''));
    $email = trim((string) ($post['email'] ?? ''));
    $message = trim((string) ($post['message'] ?? ''));
    $website = trim((string) ($post['website'] ?? ''));

    if ($website !== '') {
        return ['ok' => false, 'errors' => [], 'isBot' => true];
    }

    $errors = [];
    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    }
    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    }

    return ['ok' => $errors === [], 'errors' => $errors, 'isBot' => false];
}
