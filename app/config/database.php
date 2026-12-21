<?php
declare(strict_types=1);

// XAMPP defaults. For other values create database.local.php (ignored by Git).
$local = __DIR__ . '/database.local.php';

return is_file($local) ? require $local : [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'fixit',
    'user' => 'root',
    'password' => '',
];
