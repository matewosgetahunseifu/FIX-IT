<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__, 2));
date_default_timezone_set('UTC');

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/app.log');

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (PHP_SAPI !== 'cli') {
        http_response_code(500);
    }
    echo 'Something went wrong. Please try again later.';
    exit(1);
});

require BASE_PATH . '/app/helpers/html.php';
require __DIR__ . '/Database.php';
require __DIR__ . '/Csrf.php';
require __DIR__ . '/Router.php';
require BASE_PATH . '/app/helpers/Validator.php';
require BASE_PATH . '/app/middleware/Auth.php';
require BASE_PATH . '/app/models/User.php';
require BASE_PATH . '/app/services/RateLimiter.php';
require BASE_PATH . '/app/services/AuthService.php';
require BASE_PATH . '/app/modules/public/AuthController.php';

if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();

    // 30 minutes of inactivity ends the session.
    if (isset($_SESSION['last_seen']) && time() - $_SESSION['last_seen'] > 1800) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['last_seen'] = time();
}