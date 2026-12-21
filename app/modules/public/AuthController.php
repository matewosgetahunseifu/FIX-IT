<?php
declare(strict_types=1);

require_once BASE_PATH . '/app/services/VerificationService.php';

final class AuthController
{
    public static function register(): void
    {
        $errors = [];
        $message = '';
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = array_filter($_POST, 'is_string');
            if (!Csrf::check($_POST['csrf_token'] ?? null)) {
                $message = 'Your form expired. Please try again.';
            } elseif (!RateLimiter::hit('register|' . $_SERVER['REMOTE_ADDR'], 5, 3600)) {
                http_response_code(429);
                $message = 'Too many attempts. Please wait and try again.';
            } elseif (!($errors = AuthService::register($_POST))) {
                VerificationService::send(strtolower(trim((string) $_POST['email'])));
                $old = [];
                $message = 'Request received. If the account needs verification, a link has been sent.';
            }
        }
        require __DIR__ . '/views/register.php';
    }

    public static function login(): void
    {
        $message = '';
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = array_filter($_POST, 'is_string');
            $email = strtolower(trim($old['email'] ?? ''));
            $key = 'login|' . $email . '|' . $_SERVER['REMOTE_ADDR'];
            if (!Csrf::check($_POST['csrf_token'] ?? null)) {
                $message = 'Your form expired. Please try again.';
            } elseif (!RateLimiter::hit($key, 5, 900)) {
                http_response_code(429);
                $message = 'Too many attempts. Please wait 15 minutes.';
            } elseif (AuthService::login($email, $old['password'] ?? '')) {
                RateLimiter::clear($key);
                header('Location: login.php', true, 303);
                return;
            } else {
                $message = 'Login failed. Check your details, or your account may not be active yet.';
            }
        }
        $user = Auth::user();
        require __DIR__ . '/views/login.php';
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        header('Location: ' . $base . '/login.php', true, 303);
    }
}