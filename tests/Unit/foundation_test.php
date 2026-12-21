<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }
require dirname(__DIR__, 2) . '/app/core/bootstrap.php';

$failed = 0;
function expect(string $name, bool $ok): void
{
    global $failed;
    $failed += $ok ? 0 : 1;
    echo ($ok ? 'PASS' : 'FAIL') . ": $name" . PHP_EOL;
}

$admin = ['account_status' => 'active', 'role_name' => 'administrator', 'email_verified_at' => null];
expect('guest must log in', Auth::check(null, ['administrator']) === 401);
expect('correct role allowed', Auth::check($admin, ['administrator']) === 200);
expect('wrong role refused', Auth::check($admin, ['technician']) === 403);
expect('suspended refused', Auth::check(['account_status' => 'suspended'] + $admin, ['administrator']) === 401);
expect('unverified requester refused', Auth::check(['role_name' => 'requester'] + $admin, ['requester']) === 403);

$v = new Validator(['name' => '  Test  ', 'email' => 'bad', 'blank' => '   ', 'array' => ['x']]);
expect('text is trimmed', $v->text('name', 60) === 'Test');
$v->email('email');
$v->text('blank', 60);
$v->text('array', 60);
expect('bad inputs rejected', array_keys($v->errors()) === ['email', 'blank', 'array']);

exit($failed > 0 ? 1 : 0);
