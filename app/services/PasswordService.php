<?php
declare(strict_types=1);

require_once __DIR__ . '/Mailer.php';

final class PasswordService
{
    public static function sendLink(string $email): void
    {
        $token = bin2hex(random_bytes(32));
        $stmt = Database::connection()->prepare(
            "UPDATE users
                SET password_reset_token_hash = ?,
                    password_reset_expires_at = UTC_TIMESTAMP() + INTERVAL 1 HOUR
              WHERE email = ? AND account_status = 'active'"
        );
        $stmt->execute([hash('sha256', $token), $email]);
        if ($stmt->rowCount() === 1) {
            $config = require BASE_PATH . '/app/config/app.php';
            Mailer::send($email, 'Reset your FIX IT password',
                "Open this link within 1 hour:\n" . $config['url'] . '/index.php/password/reset?token=' . $token);
        }
    }

    /** A link works once and only before it expires. */
    public static function reset(string $token, string $password): bool
    {
        $stmt = Database::connection()->prepare(
            "UPDATE users
                SET password_hash = ?, password_reset_token_hash = NULL, password_reset_expires_at = NULL
              WHERE password_reset_token_hash = ?
                AND password_reset_expires_at > UTC_TIMESTAMP()
                AND account_status = 'active'"
        );
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), hash('sha256', $token)]);
        return $stmt->rowCount() === 1;
    }
}