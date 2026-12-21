<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about the FIX IT AMU Smart Campus Maintenance student project.">
    <title>About Us | FIX IT</title>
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
            <a class="public-nav__link" href="about.php" aria-current="page">About Us</a>
            <a class="public-nav__link" href="index.php#how-it-works">How It Works</a>
            <a class="public-nav__link" href="index.php#services">Services</a>
            <a class="public-nav__link" href="contact.php">Contact</a>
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
            <span class="home-hero__label">About the Project</span>

            <h1 class="home-hero__title">
                About <span>FIX IT</span>
            </h1>

            <p class="home-hero__description">
                A student project proposing a structured digital approach
                to campus maintenance and service request management
                at Arba Minch University.
            </p>
        </div>
    </section>

    <section class="public-section">
        <div class="public-container">
            <div class="public-section__heading">
                <span class="public-section__eyebrow">Project Overview</span>
                <h2 class="public-section__title">What Is FIX IT?</h2>
            </div>

            <p class="public-section__description">
                FIX IT stands for AMU Smart Campus Maintenance and
                Service Request Management System. It is designed as
                an academic software project to organize how campus
                community members submit maintenance concerns and
                follow their progress.
            </p>

            <p class="public-section__description">
                The proposed system provides separate working areas
                for requesters, administrators and technicians.
                Each role has specific responsibilities in the
                maintenance request process.
            </p>
        </div>
    </section>

    <section class="public-section public-section--light">
        <div class="public-container">
            <div class="public-section__heading">
                <span class="public-section__eyebrow">Our Purpose</span>
                <h2 class="public-section__title">Project Objectives</h2>
            </div>

            <div class="home-benefits">
                <article class="home-benefit">
                    <h3 class="home-benefit__title">Organize Requests</h3>
                    <p class="home-benefit__description">
                        Provide a structured way to submit and record
                        campus maintenance concerns.
                    </p>
                </article>

                <article class="home-benefit">
                    <h3 class="home-benefit__title">Support Coordination</h3>
                    <p class="home-benefit__description">
                        Support the review and assignment of maintenance
                        requests to appropriate technicians.
                    </p>
                </article>

                <article class="home-benefit">
                    <h3 class="home-benefit__title">Track Progress</h3>
                    <p class="home-benefit__description">
                        Allow requesters to follow the status and updates
                        of their submitted requests.
                    </p>
                </article>

                <article class="home-benefit">
                    <h3 class="home-benefit__title">Maintain Records</h3>
                    <p class="home-benefit__description">
                        Keep organized records of requests, assignments
                        and work progress.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="public-section">
        <div class="public-container">
            <div class="public-section__heading">
                <span class="public-section__eyebrow">System Users</span>
                <h2 class="public-section__title">Who Uses the System?</h2>
            </div>

            <div class="home-steps">
                <article class="home-step">
                    <span class="home-step__number">01</span>
                    <h3 class="home-step__title">Requesters</h3>
                    <p class="home-step__description">
                        Members of the campus community who submit
                        maintenance requests and follow their progress.
                    </p>
                </article>

                <article class="home-step">
                    <span class="home-step__number">02</span>
                    <h3 class="home-step__title">Administrators</h3>
                    <p class="home-step__description">
                        Users responsible for managing requests,
                        accounts, technicians and assignments.
                    </p>
                </article>

                <article class="home-step">
                    <span class="home-step__number">03</span>
                    <h3 class="home-step__title">Technicians</h3>
                    <p class="home-step__description">
                        Users who handle assigned maintenance work
                        and submit progress updates.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="home-cta">
        <div class="public-container">
            <h2 class="home-cta__title">Explore the FIX IT Project</h2>
            <p class="home-cta__description">
                Learn about the proposed maintenance request process
                and the services covered by the project.
            </p>

            <div class="home-hero__actions">
                <a class="public-button public-button--primary" href="index.php">
                    Back to Home
                </a>

                <a class="public-button public-button--outline" href="contact.php">
                    Contact Us
                </a>
            </div>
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
