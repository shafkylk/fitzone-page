<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FitZone</title>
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

<form action="backend/register.php" method="post">
    <input type="text" name="username" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
</form>



<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
