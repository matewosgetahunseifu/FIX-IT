<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a FIX IT account to submit and track campus maintenance requests.">
    <title>Create Account | FIX IT</title>
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body>

    <header class="public-header">
        <div class="public-container public-header__inner">
            <a href="index.php" class="public-brand">FIX IT</a>

            <nav class="public-nav" aria-label="Main navigation">
                <a href="index.php" class="public-nav__link">Home</a>
                <a href="about.php" class="public-nav__link">About Us</a>
                <a href="contact.php" class="public-nav__link">Contact</a>
            </nav>

            <div class="public-nav__actions">
                <a href="login.php" class="public-button">Log In</a>
            </div>
        </div>
    </header>

    <main class="public-container">
        <section class="public-section">
            <div class="public-registration">

                <div class="public-registration__heading">
                    <h1>Create Your Account</h1>
                    <p>
                        Register as an AMU requester to submit and track
                        campus maintenance and service requests.
                    </p>
                </div>

                <form action="register.php" method="POST" class="public-form">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
                    <?php if ($message !== ''): ?><p role="alert"><?= e($message) ?></p><?php endif; ?>
                    <?php foreach ($errors as $field => $error): ?><p role="alert"><?= e(ucfirst(str_replace('_', ' ', $field))) ?>: <?= e($error) ?></p><?php endforeach; ?>

                    <div class="public-form__group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name"
                            value="<?= e($old['first_name'] ?? '') ?>"
                            placeholder="Enter your first name" maxlength="60"
                            autocomplete="given-name" required>
                    </div>

                    <div class="public-form__group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name"
                            value="<?= e($old['last_name'] ?? '') ?>"
                            placeholder="Enter your last name" maxlength="60"
                            autocomplete="family-name" required>
                    </div>

                    <div class="public-form__group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email"
                            value="<?= e($old['email'] ?? '') ?>"
                            placeholder="Enter your email address" maxlength="150"
                            autocomplete="email" required>
                    </div>

                    <div class="public-form__group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                            value="<?= e($old['phone'] ?? '') ?>"
                            placeholder="Enter your phone number" maxlength="20"
                            autocomplete="tel">
                    </div>

                    <div class="public-form__group">
                        <label for="requester_category">Requester Category</label>
                        <select id="requester_category" name="requester_category" required>
                            <option value="">Select your category</option>
                            <option value="student" <?= ($old['requester_category'] ?? '') === 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="lecturer" <?= ($old['requester_category'] ?? '') === 'lecturer' ? 'selected' : '' ?>>Lecturer</option>
                            <option value="dormitory_proctor" <?= ($old['requester_category'] ?? '') === 'dormitory_proctor' ? 'selected' : '' ?>>Dormitory Proctor</option>
                            <option value="other_staff" <?= ($old['requester_category'] ?? '') === 'other_staff' ? 'selected' : '' ?>>Other AMU Staff</option>
                        </select>
                    </div>

                    <div class="public-form__group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                            placeholder="Create a password" autocomplete="new-password"
                            minlength="12" required>
                    </div>

                    <div class="public-form__group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Enter your password again" autocomplete="new-password"
                            minlength="12" required>
                    </div>

                    <button type="submit" class="public-button public-form__submit">
                        Create Account
                    </button>
                </form>

                <div class="public-registration__login">
                    <p>
                        Already have an account?
                        <a href="login.php">Log in here</a>.
                    </p>
                </div>

                <p class="public-registration__notice">
                    Account registration is for requesters.
                    Email verification will be required before the account
                    becomes active.
                </p>

            </div>
        </section>
    </main>

    <footer class="public-footer">
        <div class="public-container public-footer__inner">
            <div class="public-footer__brand">
                <strong>FIX IT</strong>
                <p>
                    AMU Smart Campus Maintenance and Service Request
                    Management System.
                </p>
            </div>

            <div class="public-footer__links">
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
                <a href="login.php">Log In</a>
            </div>

            <div class="public-footer__copyright">
                <p>&copy; 2026 FIX IT. Academic project.</p>
            </div>
        </div>
    </footer>

</body>
</html>