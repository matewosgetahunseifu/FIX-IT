<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/core/bootstrap.php';

$router = require BASE_PATH . '/app/config/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $_SERVER['SCRIPT_NAME']);
