<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - FitZone</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <nav>
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="trainers.php">Trainers</a>
        <a href="membership.php">Membership</a>
        <a href="blog.php">Blog</a>
        <a href="contact.php">Contact</a>

        <?php if(isset($_SESSION['user'])): ?>
            <span style="color: #fff; margin-left: 10px;">Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <a href="backend/logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section class="services">
    <h2> <span class="bold-underline"> Our Services </span> </h2>
    <div class="service-cards">
        <a href="service_details/personal-training.php" class="service-card">
            <img class="personal-train" src="images/personal-train.jpg" alt="Personal Training">
            <h3>Personal Training</h3>
            <p>One-on-one sessions with expert trainers tailored to your goals.</p>
        </a>

        <a href="service_details/nutrition-plan.php" class="service-card">
            <img class="nutrition-plan" src="images/nutrition-plan.jpg" alt="Nutrition Plan">
            <h3>Nutrition Plan</h3>
            <p>Customized meal plans to complement your fitness routine.</p>
        </a>

        <a href="service_details/group-classes.php" class="service-card">
            <img class="group-classes" src="images/group-classes.jpg" alt="Group Classes">
            <h3>Group Classes</h3>
            <p>Motivating group sessions for strength, cardio, and flexibility.</p>
        </a>

        <a href="service_details/online-coaching.php" class="service-card">
            <img class="online-coaching" src="images/online-coaching.jpg" alt="Online Coaching">
            <h3>Online Coaching</h3>
            <p>Train anywhere with virtual sessions and expert guidance.</p>
        </a>
    </div>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>

<script src="j
