<?php
declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/mailer.php';

require_post();

$name = sanitize_text($_POST['name'] ?? '');
$email = sanitize_email($_POST['email'] ?? '');
$messageBody = sanitize_text($_POST['message'] ?? '');

$errors = [];
if ($name === '') {
    $errors[] = 'Name is required.';
}
if ($email === '' || !validate_email($email)) {
    $errors[] = 'Valid email is required.';
}
if ($messageBody === '') {
    $errors[] = 'Message cannot be empty.';
}

if (!empty($errors)) {
    handle_contact_response(false, implode(' ', $errors));
}

$hashSource = $name . $email . $messageBody;
if (!prevent_duplicate_submission($hashSource)) {
    handle_contact_response(false, 'It looks like you already sent this message.');
}

$conn = get_db();
$stmt = $conn->prepare('INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
if (!$stmt) {
    handle_contact_response(false, 'Unable to save your message at this time.');
}
$stmt->bind_param('sss', $name, $email, $messageBody);

if (!$stmt->execute()) {
    handle_contact_response(false, 'Sending message failed. Please try again.');
}
$stmt->close();

$config = $GLOBALS['config'];
$lines = [
    'New contact form message',
    "Name: {$name}",
    "Email: {$email}",
    'Message:',
    $messageBody
];

send_notification_email(
    $config,
    'Contact form message',
    implode(PHP_EOL, $lines)
);

handle_contact_response(true, 'Thanks for reaching out! We will respond shortly.');

function handle_contact_response(bool $success, string $message): void
{
    if (wants_json()) {
        $status = $success ? 200 : 422;
        json_response(['success' => $success, 'message' => $message], $status);
    }
    $title = $success ? 'Message received' : 'Message issue';
    render_feedback_page($title, $message, $success, '../public/contact.html');
}

