<?php
declare(strict_types=1);

function send_notification_email(array $config, string $subject, string $message): bool
{
    $settings = $config['mail'] ?? [];
    $subjectLine = ($settings['subject_prefix'] ?? '[Site]') . ' ' . $subject;
    $headers = [
        'From' => $settings['from'] ?? 'no-reply@example.com',
        'Reply-To' => $settings['from'] ?? 'no-reply@example.com',
        'Content-Type' => 'text/plain; charset=utf-8'
    ];

    $formattedHeaders = '';
    foreach ($headers as $key => $value) {
        $formattedHeaders .= "{$key}: {$value}\r\n";
    }

    if (($settings['transport'] ?? 'mail') === 'mail') {
        return mail($settings['to'], $subjectLine, $message, $formattedHeaders);
    }

    // Simple SMTP example using sockets. Recommend swapping with PHPMailer or similar.
    // To keep this template lightweight, we return false so developers can plug preferred library.
    return false;
}

