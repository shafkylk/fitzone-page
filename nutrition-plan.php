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
        .service-header {
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
            background-
            background-image: url('../images/nutrition-plan1.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .service-header h1 {font-size: 2.8rem; font-weight: 700;}
        .service-content {max-width:1000px; margin:30px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        .service-content h2 {color:#222; margin-bottom:15px;}
        .service-content p, .service-content ul {color:#555; line-height:1.8; margin-bottom:20px;}
        .service-content ul {margin-left:20px; list-style:disc;}
        .back-btn {display:inline-block; margin-top:20px; padding:10px 20px; background:#ff7f50; color:#fff; text-decoration:none; border-radius:5px; transition:0.2s;}
        .back-btn:hover {background:#ff6333;}

        .nutrition-1{
            width: 400px;
            height:70px;
            background-color:white;
            border-radius:40px;
            box-shadow:3px 2px 2px 2px black;

        }

        .nutrition-2{
            position:relative;
         bottom:30px;
         text-shadow:none;
         letter-spacing:3px;
        }

        .highlight-5{
            
    font-size: 1.2rem;           /* slightly larger text */
    line-height: 1.8;            /* more readable */
    color: #333;                 /* darker gray for readability */
    background-color: #fff8e1;   /* subtle light background */
    padding: 15px 20px;          /* spacing around text */
    border-left: 5px solid #ff7f50; /* accent colored bar */
    border-radius: 8px;
    margin-bottom: 25px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05); /* subtle shadow */

        }
    </style>
</head>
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
    <div class="nutrition-1">
    <h1 class="nutrition-2">Nutrition Plan</h1></div>
</section>

<section class="service-content">
    <h2>About Nutrition Plan</h2>
    <p class="highlight-5">Our Nutrition Plans are personalized to complement your fitness goals. Eat right, fuel your workouts, and achieve better results with guidance from our expert nutritionists.</p>

    <h2>Plan Highlights</h2>
    <ul>
        <li>Customized meal plans</li>
        <li>Calorie and macronutrient tracking</li>
        <li>Supplement guidance</li>
        <li>Diet adjustments based on progress</li>
        <li>Support for all dietary preferences</li>
    </ul>

    <a href="../services.php" class="back-btn">← Back to Services</a>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
</footer>

</body>
</html>
