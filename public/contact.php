<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact the FIX IT student project team.">
    <title>Contact Us | FIX IT</title>
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body>

<header class="public-header">
    <div class="public-container public-header__inner">
        <a class="public-brand" href="index.php">
            <span class="public-brand__icon">F</span>
            <span>FIX IT</span>
        </a>

        <nav class="public-nav" aria-label="Main navigation">
            <a class="public-nav__link" href="index.php">Home</a>
            <a class="public-nav__link" href="about.php">About Us</a>
            <a class="public-nav__link" href="index.php#how-it-works">How It Works</a>
            <a class="public-nav__link" href="index.php#services">Services</a>
            <a class="public-nav__link" href="contact.php" aria-current="page">Contact</a>
        </nav>

        <div class="public-nav__actions">
            <a class="public-button public-button--outline" href="login.php">Log In</a>
            <a class="public-button public-button--primary" href="register.php">Register</a>
        </div>
    </div>
</header>

<main>

    <section class="home-hero">
        <div class="public-container home-hero__content">
            <span class="home-hero__label">Get in Touch</span>

            <h1 class="home-hero__title">
                Contact <span>FIX IT</span>
            </h1>

            <p class="home-hero__description">
                Have a question or feedback about the FIX IT project?
                Use the contact form below to send a message.
            </p>
        </div>
    </section>

    <section class="public-section">
        <div class="public-container">
            <div class="public-section__heading">
                <span class="public-section__eyebrow">Send a Message</span>
                <h2 class="public-section__title">We Welcome Your Feedback</h2>
                <p class="public-section__description">
                    Complete the fields below. All fields are required.
                </p>
            </div>

            <form action="#" method="post">
                <div>
                    <label for="sender-name">Full Name</label>
                    <input
                        type="text"
                        id="sender-name"
                        name="sender_name"
                        placeholder="Enter your full name"
                        autocomplete="name"
                        maxlength="120" required
                    >
                </div>

                <div>
                    <label for="sender-email">Email Address</label>
                    <input
                        type="email"
                        id="sender-email"
                        name="sender_email"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        maxlength="150" required
                    >
                </div>

                <div>
                    <label for="subject">Subject</label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter message subject"
                        maxlength="150" required
                    >
                </div>

                <div>
                    <label for="message">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Write your message here..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="public-button public-button--primary">
                    Send Message
                </button>
            </form>

            <p class="public-section__description">
                Note: This contact form is currently a frontend design.
                Message submission, validation and secure storage will
                be implemented in a later development step.
            </p>
        </div>
    </section>

</main>

<footer class="public-footer">
    <div class="public-container public-footer__inner">
        <div class="public-footer__brand">
            <strong>FIX IT</strong>
            <p>AMU Smart Campus Maintenance and Service Request Management System</p>
        </div>

        <nav class="public-footer__links" aria-label="Footer navigation">
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Log In</a>
        </nav>

        <p class="public-footer__copyright">
            A proposed student project for AMU campus.
            Not an officially adopted AMU service.
        </p>
    </div>
</footer>

</body>
</html>
