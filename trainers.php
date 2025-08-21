<?php
session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainers - FitZone</title>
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

<section class="trainers-section">
   <div class="trainers"> <h1 >Meet Our Trainers</h1></div>
    <div class="cards">
        <div class="card">
            <img class="chamara" style="width: 380px; height: 350px;" src="images/trainer1.png" alt="Trainer 1">
            <h3>Mr.Chamara</h3>
            <p>Expert in strength training and bodybuilding.</p>
        </div>
        <div class="card">
            <img class="sayyaf" style="width: 350px; height: 350px; margin-top:30px;" src="images/trainer2.png" alt="Trainer 2">
            <h3>Sayyaf Ahamed</h3>
            <p>Certified yoga instructor and flexibility specialist.</p>
        </div>
        <div class="card">
            <img class="hakeem" style="width: 350px; height: 350px;" src="images/trainer3.png" alt="Trainer 3">
            <h3>Mohamed Hakeem</h3>
            <p>Cardio and high-intensity interval training expert.</p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
