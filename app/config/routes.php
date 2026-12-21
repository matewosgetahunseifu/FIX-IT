<?php
declare(strict_types=1);

require_once BASE_PATH . '/app/modules/public/VerificationController.php';
require_once BASE_PATH . '/app/modules/public/PasswordController.php';

$router = new Router();
$router->get('/', fn () => require BASE_PATH . '/app/modules/public/views/home.php');

$router->post('/logout', [AuthController::class, 'logout']);

foreach (['/verify-email' => 'verify', '/resend-verification' => 'resend'] as $path => $action) {
    $router->get($path, [VerificationController::class, $action]);
    $router->post($path, [VerificationController::class, $action]);
}

foreach (['/password/forgot' => 'forgot', '/password/reset' => 'reset'] as $path => $action) {
    $router->get($path, [PasswordController::class, $action]);
    $router->post($path, [PasswordController::class, $action]);
}

return $router;