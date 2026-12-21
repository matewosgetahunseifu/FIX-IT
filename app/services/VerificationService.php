<?php
declare(strict_types=1);

require_once __DIR__ . '/Mailer.php';

final class VerificationService
{
    /** Sends a new link if this email has a pending requester account. */
    public static function send(string $email): void
    {
        $token = bin2hex(random_bytes(32));
        $stmt = Database::connection()->prepare(
            "UPDATE users u JOIN roles r ON r.role_id = u.role_id
                SET u.email_verification_token_hash = ?,
                    u.email_verification_expires_at = UTC_TIMESTAMP() + INTERVAL 24 HOUR
              WHERE u.email = ? AND u.account_status = 'pending' AND r.role_name = 'requester'"
        );
        $stmt->execute([hash('sha256', $token), $email]);
        if ($stmt->rowCount() === 1) {
            $config = require BASE_PATH . '/app/config/app.php';
            Mailer::send($email, 'Verify your FIX IT account',
                "Open this link within 24 hours:\n" . $config['url'] . '/index.php/verify-email?token=' . $token);
        }
    }

    /** A link works once and only before it expires. */
    public static function verify(string $token): bool
    {
        $stmt = Database::connection()->prepare(
            "UPDATE users
                SET account_status = 'active', email_verified_at = UTC_TIMESTAMP(),
                    email_verification_token_hash = NULL, email_verification_expires_at = NULL
              WHERE email_verification_token_hash = ?
                AND email_verification_expires_at > UTC_TIMESTAMP()
                AND account_status = 'pending'"
        );
        $stmt->execute([hash('sha256', $token)]);
        return $stmt->rowCount() === 1;
    }
}