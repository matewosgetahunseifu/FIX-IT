<?php $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Password Reset | FIX IT</title>
    <link rel="stylesheet" href="<?= e($base) ?>/assets/css/public.css">
</head>
<body>
<main class="public-container public-section">
    <h1>Password Reset</h1>
    <?php if ($message !== ''): ?><p role="alert"><?= e($message) ?></p><?php endif; ?>

    <?php if ($mode === 'forgot'): ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="150" required>
            <button type="submit" class="public-button">Send reset link</button>
        </form>
    <?php elseif ($mode === 'reset'): ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" minlength="12" autocomplete="new-password" required>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="12" autocomplete="new-password" required>
            <button type="submit" class="public-button">Change password</button>
        </form>
    <?php endif; ?>

    <p><a href="<?= e($base) ?>/login.php">Go to Login</a></p>
</main>
</body>
</html>