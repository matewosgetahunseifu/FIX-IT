<?php $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email Verification | FIX IT</title>
    <link rel="stylesheet" href="<?= e($base) ?>/assets/css/public.css">
</head>
<body>
<main class="public-container public-section">
    <h1>Email Verification</h1>
    <?php if ($message !== ''): ?><p role="alert"><?= e($message) ?></p><?php endif; ?>

    <?php if ($mode === 'verify'): ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
            <button type="submit" class="public-button">Verify my email</button>
        </form>
    <?php elseif ($mode === 'resend'): ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="150" required>
            <button type="submit" class="public-button">Send new link</button>
        </form>
    <?php endif; ?>

    <p><a href="<?= e($base) ?>/login.php">Go to Login</a></p>
    <p><a href="<?= e($base) ?>/index.php/resend-verification">Send a new link</a></p>
</main>
</body>
</html>