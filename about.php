<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About FitZone</title>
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

<section class="about">
    <h1>About FitZone Fitness Center</h1>
    <p>FitZone Fitness Center is dedicated to helping you achieve a balanced lifestyle through exercise, nutrition, and wellness programs.</p>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>
</body>
</html>
