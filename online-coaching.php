<?php
session_start();
$user = isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition Plan - FitZone</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {font-family:'Segoe UI',sans-serif; background:#f7f7f7; margin:0; padding:0;}
        .service-header {background:url('../images/online-coach1.jpg') center/cover no-repeat; height:300px; display:flex; align-items:center; justify-content:center; color:#fff; text-shadow:1px 1px 5px #000; }
        .service-header h1 {font-size:3rem; margin:0;}
        .service-content {max-width:1000px; margin:30px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .service-content h2 {color:#222; margin-bottom:15px;}
        .service-content p, .service-content ul {color:#555; line-height:1.8; margin-bottom:20px;}
        .service-content ul {margin-left:20px; list-style:disc;}
        .back-btn {display:inline-block; margin-top:20px; padding:10px 20px; background:#ff7f50; color:#fff; text-decoration:none; border-radius:5px; transition:0.2s;}
        .back-btn:hover {background:#ff6333;}
        footer {text-align:center; padding:20px 0; background:#222; color:#fff;}

        


       
        
    </style></head>
<body>

<header>
    <nav>
        <a href="../index.php">Home</a>
        <a href="../services.php">Services</a>
        <a href="../trainers.php">Trainers</a>
        <a href="../membership.php">Membership</a>
        <a href="../blog.php">Blog</a>
        <a href="../contact.php">Contact</a>
        <?php if($user): ?>
            <span style="color:#fff; margin-left:10px;">Welcome, <?php echo $user; ?></span>
            <a href="../backend/logout.php">Logout</a>
        <?php else: ?>
            <a href="../login.php">Login</a>
            <a href="../register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>


<section class="service-header">
    <div class="banner-text">
        <h1>Train Anywhere. Anytime. With Expert Guidance.</h1>
        <p class="banner-subtitle">Personalized online coaching to reach your fitness goals from home.</p>
        <a href="#service-content" class="banner-btn">Get Started</a>
    </div>
</section>


<section class="service-content">
    <h2>About Online Coaching</h2>
    <p class="highlighted-text">
        Achieve your fitness goals anytime, anywhere with our Online Coaching program. Receive personalized workout plans, expert guidance, and continuous motivation — all from the comfort of your home. Perfect for busy lifestyles, remote training, or anyone looking to stay consistent and accountable.
    </p>

    <h2>Program Highlights</h2>
    <ul>
        <li>Virtual one-on-one sessions</li>
        <li>Customized workout plans</li>
        <li>Progress tracking and feedback</li>
        <li>Nutrition guidance</li>
        <li>Flexible scheduling to fit your lifestyle</li>
    </ul>

    <a href="../services.php" class="back-btn">← Back to Services</a>
</section>


<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>

</body>
</html>
