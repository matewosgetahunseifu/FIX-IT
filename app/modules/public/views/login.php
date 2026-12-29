<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to the FIX IT AMU maintenance service system.">
    <title>Login | FIX IT - AMU</title>
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body>

<div class="public-container">

    <header class="public-header">
        <div class="public-header__inner">
            <a href="index.php" class="public-brand">
                <span class="public-brand__icon">F</span>
                <span>AMU Maintenance System</span>
            </a>

            <nav class="public-nav">
                <a href="index.php" class="public-nav__link">Home</a>
                <a href="about.php" class="public-nav__link">About Us</a>
                <a href="contact.php" class="public-nav__link">Contact</a>
            </nav>
        </div>
    </header>

    <main class="public-section">
        <div style="max-width: 460px; margin: 40px auto;">

            <p class="public-section__eyebrow">Welcome Back</p>

            <h1 class="public-section__title">Login to FIX IT</h1>

            <p class="public-section__description">
                Sign in to access your maintenance service account.
            </p>

            <?php if ($user !== null): ?>
                <p>You are signed in as <?= e($user['first_name']) ?> (<?= e($user['role_name']) ?>). Your dashboard is not built yet.</p>
                <form action="index.php/logout" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
                    <button type="submit" class="public-button">Log out</button>
                </form>
            <?php else: ?>
                <form action="login.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
                    <?php if ($message !== ''): ?><p role="alert"><?= e($message) ?></p><?php endif; ?>

                    <div style="margin-bottom: 20px;">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($old['email'] ?? '') ?>"
                            autocomplete="email"
                            required
                            style="display:block; width:100%; padding:12px; margin-top:8px;"
                        >
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            style="display:block; width:100%; padding:12px; margin-top:8px;"
                        >
                    </div>

                    <button type="submit" class="public-button public-button--primary">
                        Login
                    </button>
                </form>

                <p style="margin-top:20px;">
                    <a href="index.php/password/forgot">Forgot your password?</a>
                </p>
            <?php endif; ?>

            <p style="margin-top:20px;">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

        </div>
    </main>

    <footer class="public-footer">
        <div class="public-footer__inner">
            <p class="public-footer__copyright">
                &copy; 2026 FIX IT - AMU Smart Campus Maintenance System.
            </p>
        </div>
    </footer>

</div>

</body>
</html>