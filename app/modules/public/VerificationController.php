<?php
declare(strict_types=1);

require_once BASE_PATH . '/app/services/VerificationService.php';

final class VerificationController
{
    public static function verify(): void
    {
        $mode = 'verify';
        $message = '';
        $token = $_GET['token'] ?? '';
        $token = is_string($token) ? $token : '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mode = 'done';
            $message = VerificationService::verify($token)
                ? 'Your email is verified. You can log in now.'
                : 'This link is invalid or has expired. Request a new one.';
        }
        require __DIR__ . '/views/verify.php';
    }

    public static function resend(): void
    {
        $mode = 'resend';
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            if (!RateLimiter::hit('resend|' . $_SERVER['REMOTE_ADDR'], 3, 3600)) {
                http_response_code(429);
                $message = 'Too many attempts. Please wait and try again.';
            } else {
                VerificationService::send(is_string($email) ? strtolower(trim($email)) : '');
                $message = 'If an account is waiting for verification, a new link has been sent.';
            }
        }
        require __DIR__ . '/views/verify.php';
    }
}