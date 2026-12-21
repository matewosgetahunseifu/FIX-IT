<?php
declare(strict_types=1);

final class Mailer
{
    /** Temporary: writes the message to a private log, for this computer only. */
    public static function send(string $to, string $subject, string $body): void
    {
        if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
            error_log('Email not sent: no mail server is set up yet.');
            return;
        }
        file_put_contents(
            BASE_PATH . '/storage/logs/mail.log',
            "To: $to\nSubject: $subject\n$body\n\n",
            FILE_APPEND | LOCK_EX
        );
    }
}