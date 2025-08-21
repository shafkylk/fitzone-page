<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>


<body>

<header>
    <nav>
    
        <div><a href="index.php">Home</a></div>
        <div><a href="services.php">Services</a></div>
        <div><a href="trainers.php">Trainers</a></div>
        <div><a href="membership.php">Membership</a></div>
        <div><a href="blog.php">Blog</a></div>
        <div><a href="contact.php">Contact</a></div>
        </div>

        <?php if(isset($_SESSION['user'])): ?>
            <span style="color: #fff; margin-left: 10px;">Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            <a href="backend/logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<section class="hero" style="background: url('images/hero.jpg') no-repeat center/cover; height: 80vh; display:flex; align-items:center; justify-content:center; text-align:center; color:#fff;">
    <div class="Text-size">
        <h2 class="hero-title">FIT FOR LIFE</h2>
        <h1 class="hero-body-fitness">FIT ZONE</h1>
        <div class="hero-intro-text">
            When we created Gym Base, we knew we wanted to be more than just a simple gym. Having worked in traditional gyms in the past
        </div>
        <a href="membership.php" class="hero-button">BE ONE OF US</a>
    </div>
</section>





<section class="features" style="display:grid; grid-template-columns: repeat(auto-fit,minmax(250px,1fr)); gap:20px; padding:50px 20px;">
    <div class="feature-card" style="padding:20px; background:#f5f5f5; border-radius:10px; text-align:center;">
        <img  src="images/personal-train"  alt="Personal Training" style="width:80px; margin-bottom:15px;">
        <h3>Personal Training</h3>
        <p>Get one-on-one sessions with expert trainers tailored to your goals.</p>
    </div>
    <div class="feature-card" style="padding:20px; background:#f5f5f5; border-radius:10px; text-align:center;">
        <img src="images/nutrition-plan" alt="Nutrition Plan" style="width:80px; margin-bottom:15px;">
        <h3>Nutrition Plan</h3>
        <p>Customized meal plans to complement your fitness routine.</p>
    </div>
    <div class="feature-card" style="padding:20px; background:#f5f5f5; border-radius:10px; text-align:center;">
        <img src="images/group-classes" alt="Group Classes" style="width:80px; margin-bottom:15px;">
        <h3>Group Classes</h3>
        <p>Join motivating group sessions for strength, cardio, and flexibility.</p>
    </div>
</section>

<section class="testimonials" style="padding:50px 20px; background:#eee; text-align:center;">
    <h2 style="margin-bottom:40px;">What Our Clients Say</h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fit,minmax(250px,1fr)); gap:20px;">
        <div style="background:#fff; padding:20px; border-radius:10px;">“Best fitness center ever! Trainers are very professional.” – John D.</div>
        <div style="background:#fff; padding:20px; border-radius:10px;">“I love the group classes. Highly motivating environment!” – Sarah K.</div>
        <div style="background:#fff; padding:20px; border-radius:10px;">“Nutrition plan helped me lose weight quickly and safely.” – Mike P.</div>
    </div>
</section>

<section class="cta" style="background:#ff5722; color:#fff; padding:50px 20px; text-align:center;">
    <h2>Ready to Transform Your Life?</h2>
    <a href="appointment.php" style="padding:15px 30px; background:#fff; color:#ff5722; border-radius:8px; text-decoration:none; font-weight:bold; margin-top:20px; display:inline-block;">Book Your Appointment</a>
</section>


<!-- Search Section -->
<section class="search-section">
  <form action="backend/search.php" method="GET" class="search-form">
    <input type="text" name="query" placeholder="Search services or info..." required>
    <button type="submit">Search</button>
  </form>
</section>







<footer>
    <p>&copy; 2025 FitZone Fitness Center</p>
    <h3></h3>
</footer>

<script src="js/script.js"></script>
</body>
</html>
