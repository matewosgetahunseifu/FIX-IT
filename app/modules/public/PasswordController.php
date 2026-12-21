<?php
declare(strict_types=1);

require_once BASE_PATH . '/app/services/PasswordService.php';

final class PasswordController
{
    public static function forgot(): void
    {
        $mode = 'forgot';
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            if (!RateLimiter::hit('forgot|' . $_SERVER['REMOTE_ADDR'], 3, 3600)) {
                http_response_code(429);
                $message = 'Too many attempts. Please wait and try again.';
            } else {
                PasswordService::sendLink(is_string($email) ? strtolower(trim($email)) : '');
                $message = 'If an active account uses this email, a reset link has been sent.';
            }
        }
        require __DIR__ . '/views/password.php';
    }

    public static function reset(): void
    {
        $mode = 'reset';
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = is_string($_GET['token'] ?? null) ? $_GET['token'] : '';
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            if (mb_strlen($password) < 12 || strlen($password) > 72) {
                $message = 'Use 12 to 72 characters.';
            } elseif ($password !== ($_POST['password_confirmation'] ?? null)) {
                $message = 'The passwords do not match.';
            } else {
                $mode = 'done';
                $message = PasswordService::reset($token, $password)
                    ? 'Your password was changed. You can log in now.'
                    : 'This link is invalid or has expired. Request a new one.';
            }
        }
        require __DIR__ . '/views/password.php';
    }
}