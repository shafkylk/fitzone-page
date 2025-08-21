<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership - FitZone</title>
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



<section class="membership-section">
    <div class="planss"><h1>Membership Plans</h1></div>
    <div class="cards">
        <div class="card">
            <h3>Bronze</h3>\
            <div class="bronze">
            <img class="imgg" src="images/bronze" alt="">
            </div>
            <p> <span class="access">Access to gym equipment and group classes. Price: $30/month.</span></p>
        </div>
        <div class="card">
            <h3>Silver</h3>
            <div class="silver">
            <img class="img-gold" src="images/silver" alt="">
            </div>
            <p> <span class="pt">Includes personal training sessions and nutrition guidance. Price: $60/month.</span></p>
        </div>
        <div class="card">
            
            <h3>Gold</h3>
            
            <div class="gold">
            <img class="img-vip" src="images/gold" alt="">
            </div>
            <p><span class="all">All benefits including 24/7 gym access and unlimited classes. Price: $100/month.</span></p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
