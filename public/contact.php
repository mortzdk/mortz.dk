<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/contact/validate.php';
require_once __DIR__ . '/../src/contact/mailer.php';

// Validates a submission and, if valid, delivers it via $mailFn. Return shape matches
// validate_submission() plus 'sent' => bool (whether delivery was attempted and succeeded).
function handle_contact_request(array $post, callable $mailFn): array
{
    $result = validate_submission($post);
    $result['sent'] = false;

    if ($result['ok'] === true) {
        $name = trim((string) ($post['name'] ?? ''));
        $email = trim((string) ($post['email'] ?? ''));
        $message = trim((string) ($post['message'] ?? ''));
        $result['sent'] = send_contact_mail($mailFn, $name, $email, $message);
    }

    return $result;
}

function contact_post_values(array $post): array
{
    return [
        'name' => is_string($post['name'] ?? null) ? trim($post['name']) : '',
        'email' => is_string($post['email'] ?? null) ? trim($post['email']) : '',
        'message' => is_string($post['message'] ?? null) ? trim($post['message']) : '',
    ];
}

function contact_render_thank_you(): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Message sent — mortz.dk</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div data-theme="dark" style="width:100%;min-height:100vh;box-sizing:border-box">
  <div class="container" style="padding:80px 0;max-width:480px">
    <div class="prompt" style="color:var(--text-secondary);font-size:13px">$ mail --sent</div>
    <h1 style="margin:16px 0 8px">Thanks, message sent.</h1>
    <p style="color:var(--text-secondary)">I will get back to you soon.</p>
    <p><a href="/#contact">&larr; back to mortz.dk</a></p>
  </div>
</div>
</body>
</html>
<?php
}

// Only runs when this file is the actual HTTP entry point, not when `require`d by tests.
if (php_sapi_name() !== 'cli' && basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'contact.php') {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(303);
        header('Location: /#contact');
        exit;
    }

    $result = handle_contact_request($_POST, 'mail');

    if ($result['isBot'] === true || ($result['ok'] === true && $result['sent'] === true)) {
        contact_render_thank_you();
    } elseif ($result['ok'] === true) {
        // Validated fine, but mail delivery failed.
        $contactValues = contact_post_values($_POST);
        $contactErrors = ['_general' => 'Something went wrong sending your message. Please email contact@mortz.dk directly.'];
        http_response_code(500);
        require __DIR__ . '/index.php';
    } else {
        $contactValues = contact_post_values($_POST);
        $contactErrors = $result['errors'];
        http_response_code(422);
        require __DIR__ . '/index.php';
    }
}
