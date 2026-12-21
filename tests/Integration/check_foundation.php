<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }
require dirname(__DIR__, 2) . '/app/core/bootstrap.php';

$count = (int) Database::connection()->query('SELECT COUNT(*) FROM request_statuses')->fetchColumn();
echo 'PHP ' . PHP_VERSION . PHP_EOL;
echo ($count === 9 ? 'PASS' : 'FAIL') . ": database connection, statuses = $count" . PHP_EOL;
$_SESSION = [];
$token = Csrf::token();
echo (Csrf::check($token) && !Csrf::check('wrong') ? 'PASS' : 'FAIL') . ': CSRF check' . PHP_EOL;
