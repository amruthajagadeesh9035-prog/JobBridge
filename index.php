
<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerConnect | Job Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <h2>Career<span>Connect</span></h2>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#jobs">Jobs</a>
            <a href="login.php">Applicant Login</a>
            <a href="admin/admin_login.php">Admin</a>
        </div>

        <a href="register.php" class="nav-button">Register Now</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <p class="tagline">YOUR CAREER STARTS HERE</p>

        <h1>Find Your Dream Job<br>
        Build Your <span>Future</span></h1>

        <p class="hero-description">
            Discover exciting career opportunities and connect
            with employers. Take the next step towards your dream career.
        </p>

        <div class="hero-buttons">
            <a href="register.php" class="primary-button">Apply for Jobs</a>
            <a href="login.php" class="secondary-button">Applicant Login</a>
        </div>
    </div>
</section>

<section class="about" id="about">
    <h2>Welcome to CareerConnect</h2>
    <p>
        CareerConnect is an online job registration portal that helps
        job seekers submit their details and explore career opportunities.
    </p>
</section>

<section class="jobs" id="jobs">
    <h2>Popular Job Categories</h2>

    <div class="job-container">

        <div class="job-card">
            <h3>Software Development</h3>
            <p>Explore software and web development opportunities.</p>
        </div>

        <div class="job-card">
            <h3>Data Analytics</h3>
            <p>Discover opportunities in data analysis and reporting.</p>
        </div>

        <div class="job-card">
            <h3>Digital Marketing</h3>
            <p>Build your career in digital marketing and branding.</p>
        </div>

        <div class="job-card">
            <h3>Human Resources</h3>
            <p>Explore recruitment and people management roles.</p>
        </div>

    </div>
</section>

<section class="cta">
    <h2>Ready to Start Your Career?</h2>
    <p>Register today and take your first step towards new opportunities.</p>
    <a href="register.php" class="primary-button">Register Now</a>
</section>

<footer>
    <p>© 2026 CareerConnect. All Rights Reserved.</p>
</footer>

</body>
</html>
