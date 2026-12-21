<?php
declare(strict_types=1);

// Run once from Command Prompt. It cannot be run from a browser.
if (PHP_SAPI !== 'cli') { exit; }
require __DIR__ . '/bootstrap.php';

$db = Database::connection();
$exists = $db->query("SELECT COUNT(*) FROM users u JOIN roles r ON r.role_id = u.role_id WHERE r.role_name = 'administrator'");
if ((int) $exists->fetchColumn() > 0) {
    exit('An administrator already exists.' . PHP_EOL);
}

function ask(string $label): string
{
    echo $label . ': ';
    return trim((string) fgets(STDIN));
}

$v = new Validator([
    'first_name' => ask('First name'),
    'last_name' => ask('Last name'),
    'email' => ask('Email'),
]);
$first = $v->text('first_name', 60);
$last = $v->text('last_name', 60);
$email = $v->email('email');
$password = ask('Password, 12 to 72 characters (it will be visible)');
if ($v->errors() || mb_strlen($password) < 12 || strlen($password) > 72) {
    exit('Invalid details. Nothing was created.' . PHP_EOL);
}

$db->prepare(
    "INSERT INTO users (role_id, first_name, last_name, email, password_hash, account_status, email_verified_at)
     SELECT role_id, ?, ?, ?, ?, 'active', UTC_TIMESTAMP() FROM roles WHERE role_name = 'administrator'"
)->execute([$first, $last, $email, password_hash($password, PASSWORD_DEFAULT)]);
echo 'Administrator created.' . PHP_EOL;