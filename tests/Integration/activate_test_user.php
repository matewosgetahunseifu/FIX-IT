<?php
declare(strict_types=1);

// LOCAL TESTING ONLY, until email verification is built.
if (PHP_SAPI !== 'cli') { exit; }
require dirname(__DIR__, 2) . '/app/core/bootstrap.php';

$email = strtolower(trim($argv[1] ?? ''));
if (!str_ends_with($email, '@example.test')) {
    exit('Use a test address ending in @example.test' . PHP_EOL);
}
$stmt = Database::connection()->prepare(
    "UPDATE users SET account_status = 'active', email_verified_at = UTC_TIMESTAMP()
      WHERE email = ? AND account_status = 'pending'"
);
$stmt->execute([$email]);
echo $stmt->rowCount() === 1 ? 'Activated.' . PHP_EOL : 'No pending account found.' . PHP_EOL;