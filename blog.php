<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FitZone Blog</title>
<link rel="stylesheet" href="css/style.css">
<style>
    body {
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f9f9f9;
        color: #333;
        line-height: 1.8;
    }

    /* Page Header */
    header {
        color: white;
        text-align: center;
        padding: 50px 20px;
    }

    header h1 {
        margin: 0;
        font-size: 3em;
    }

    /* Blog section container */
    .blog-section {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
    }

    /* Each blog topic */
    .blog-topic {
        margin-bottom: 60px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s;
    }

    .blog-topic:hover {
        transform: translateY(-5px);
    }

    .blog-topic img {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    .blog-content {
        padding: 30px 25px;
    }

    .blog-content h2 {
        margin-top: 0;
        color: #1abc9c;
        font-size: 2em;
        margin-bottom: 15px;
    }

    .blog-content p {
        font-size: 1.1em;
        color: #555;
        margin-bottom: 15px;
    }

    /* ===== Workout Images Grid ===== */
    .workout-images {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        padding: 20px;
    }

    .workout-images img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }

    .workout-images img:hover {
        transform: scale(1.05);
    }

    /* ===== Workout Notes Box Style ===== */
    .workout-notes {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
    }

    .note-box {
        background: #f0fdfa;
        border-left: 5px solid #1abc9c;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }

    .note-box:hover {
        transform: translateY(-3px);
    }

    .note-box h3 {
        margin: 0 0 10px;
        color: #1abc9c;
        font-size: 1.4em;
    }

    .note-box ul {
        margin: 0;
        padding-left: 20px;
        color: #444;
    }

    .note-box li {
        margin-bottom: 8px;
    }

    footer {
        background-color: #1abc9c;
        color: white;
        text-align: center;
        padding: 25px 0;
        margin-top: 40px;
    }

    .food-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.food-item {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-align: center;
}

.food-item img {
    width: 100%;
    max-height: 180px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.food-item h3 {
    margin: 10px 0;
    color: #333;
}

.success-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.success-item {
    background: #fff;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.success-item img {
    width: 100%;
    max-height: 280px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
}

.success-item p {
    font-size: 14px;
    color: #333;
}

.blog-topic h2{
    color:#1abc9c;}

    /* Navbar styles (green background) */
nav {
    display: flex;
    justify-content: center;
    gap: 80px;
    background-color: #1abc9c; /* default greenish color */
    padding: 15px 0;
    position: sticky;
    top: 0;
    z-index: 100;
}

nav a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s;
    font-size: 18px;
}

nav a:hover,
nav a.active {
    color: #e74c3c;
}

/* Blog page header with curved white background */
.blog-header {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    background-color: white;  /* white background for header */
    border-radius: 0 0 40px 40px; /* curved bottom corners */
    margin-bottom: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.blog-header h1 {
    color: #1abc9c;  /* greenish text color to match navbar */
    font-size: 3em;
    text-align: center;
    margin: 0;
}





    @media (max-width: 768px) {
        .workout-notes {
            grid-template-columns: 1fr;
        }
    }

</style>
</head>
<body>

<!-- Default navigation bar -->
<!-- Navbar -->
<nav>
    <a href="index.php">Home</a>
    <a href="services.php">Services</a>
    <a href="trainers.php">Trainers</a>
    <a href="membership.php">Membership</a>
    <a href="blog.php" class="active">Blog</a>
    <a href="contact.php">Contact</a>
</nav>

<!-- Page Header -->
<header class="blog-header">
    <h1>FitZone Blog</h1>
</header>


<div class="blog-section">

    <!-- Topic 1: 5 Effective Workouts -->
    <div class="blog-topic">
        <div class="workout-images">
            <img src="images/kettlebell-swing.jpg" alt="Kettlebell Swing">
            <img src="images/cycling.jpg" alt="Cycling">
            <img src="images/burpees-1.jpg" alt="Burpees">
            <img src="images/mountain-climb.jpg" alt="Mountain Climb">
            <img src="images/jump-rope.jpg" alt="Jump Rope">
        </div>
        <div class="blog-content">
            <h2>5 Effective Workouts</h2>
            <p>Working out effectively doesn’t always mean spending hours in the gym. Here are 5 workouts that target major muscle groups, increase stamina, and improve overall health...</p>
            
            <!-- Workout Notes Section -->
            <div class="workout-notes">
                <div class="note-box">
                    <h3>Jump Rope</h3>
                    <ul>
                        <li><strong>Description:</strong> Continuous jumping with a rope for 15–20 minutes.</li>
                        <li><strong>Benefit:</strong> Full-body cardio, improves coordination, strengthens legs, and burns calories.</li>
                    </ul>
                </div>
                <div class="note-box">
                    <h3>Burpees</h3>
                    <ul>
                        <li><strong>Description:</strong> From standing → squat → push-up → jump up, repeat.</li>
                        <li><strong>Benefit:</strong> Works almost every muscle group, raises heart rate, and accelerates fat loss.</li>
                    </ul>
                </div>
                <div class="note-box">
                    <h3>Mountain Climbers</h3>
                    <ul>
                        <li><strong>Description:</strong> Start in push-up position and alternate driving knees toward chest quickly.</li>
                        <li><strong>Benefit:</strong> Core-focused cardio, strengthens arms and legs, burns fat.</li>
                    </ul>
                </div>
                <div class="note-box">
                    <h3>Cycling</h3>
                    <ul>
                        <li><strong>Description:</strong> Alternate between high-speed pedaling and slow recovery periods.</li>
                        <li><strong>Benefit:</strong> Low-impact, tones legs, builds endurance, and burns calories.</li>
                    </ul>
                </div>
                <div class="note-box">
                    <h3>Kettlebell Swings</h3>
                    <ul>
                        <li><strong>Description:</strong> Swing kettlebell from between legs to chest level using hip thrusts.</li>
                        <li><strong>Benefit:</strong> Engages glutes, hamstrings, core, and shoulders; burns calories and builds strength.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

     <div class="blog-topic">
    <h2>Healthy Food Recipes for Busy People</h2>
    <p>
        Eating healthy doesn’t have to be time-consuming. Here are 4 quick and nutritious recipes that are 
        perfect for busy schedules. Each recipe includes ingredients, preparation steps, and benefits.
    </p>

    <div class="food-grid">
        <div class="food-item">
            <img src="images/oats.jpg" alt="Overnight Oats">
            <h3>Overnight Oats (5 min prep)</h3>
            <p><strong>Ingredients:</strong> Rolled oats, low-fat milk or yogurt, chia seeds, honey, fruits (banana, berries, apple).</p>
            <p><strong>How to Make:</strong> Mix oats, milk, and chia seeds in a jar. Refrigerate overnight. Add fruits in the morning.</p>
            <p><strong>Benefit:</strong> High fiber, keeps you full, supports weight control.</p>
        </div>

        <div class="food-item">
            <img src="images/stir-fry.jpg" alt="Chicken Veggie Stir Fry">
            <h3>Chicken & Veggie Stir-Fry (15 min)</h3>
            <p><strong>Ingredients:</strong> Chicken breast, bell peppers, broccoli, carrots, soy sauce, garlic.</p>
            <p><strong>How to Make:</strong> Stir-fry chicken strips until golden, add veggies, season with soy sauce and garlic.</p>
            <p><strong>Benefit:</strong> Lean protein + vegetables = low-calorie, nutrient-rich meal.</p>
        </div>

        <div class="food-item">
            <img src="images/tuna-salad.jpg" alt="Tuna Salad Wrap">
            <h3>Tuna Salad Wrap (10 min)</h3>
            <p><strong>Ingredients:</strong> Canned tuna, Greek yogurt (instead of mayo), cucumber, lettuce, whole-grain tortilla.</p>
            <p><strong>How to Make:</strong> Mix tuna with yogurt, fill wrap with tuna and veggies, roll it up.</p>
            <p><strong>Benefit:</strong> High-protein, quick lunch on-the-go, supports fat loss.</p>
        </div>

        <div class="food-item">
            <img src="images/egg-muffins.jpg" alt="Egg Muffins">
            <h3>Egg Muffins (15–20 min bake)</h3>
            <p><strong>Ingredients:</strong> Eggs, spinach, tomato, bell pepper, cheese (optional).</p>
            <p><strong>How to Make:</strong> Whisk eggs, add chopped veggies, pour into muffin tray, bake until firm.</p>
            <p><strong>Benefit:</strong> Portable, protein-packed breakfast/snack.</p>
        </div>
    </div>
</div>

<div class="blog-topic">
    <h2>Success Stories</h2>
    <p>
        Here are some amazing transformation stories from our FitZone members. 
        Each picture represents dedication, consistency, and the power of healthy living.
    </p>

    <div class="success-grid">
        <div class="success-item">
            <img src="images/one.jpg" alt="Success Story 1">
            <p><strong>Ali – Lost 25kg:</strong> From struggling with energy to running 5k daily.</p>
        </div>

        <div class="success-item">
            <img src="images/two.jpg" alt="Success Story 2">
            <p><strong>Sarah – Lost 18kg:</strong> Changed her lifestyle with healthy meals and workouts.</p>
        </div>

        <div class="success-item">
            <img src="images/three.jpg" alt="Success Story 3">
            <p><strong>Kamal – Lost 30kg:</strong> Replaced fast food with clean eating + cardio.</p>
        </div>

        <div class="success-item">
            <img src="images/four.jpg" alt="Success Story 4">
            <p><strong>Anjali – Lost 12kg:</strong> Focused on home workouts and consistency.</p>
        </div>

        <div class="success-item">
            <img src="images/five.jpg" alt="Success Story 5">
            <p><strong>Ravi – Lost 20kg:</strong> Went from unhealthy habits to an active lifestyle.</p>
        </div>

        <div class="success-item">
            <img src="images/six.jpg" alt="Success Story 6">
            <p><strong>Fatima – Lost 15kg:</strong> Combined yoga, cardio, and mindful eating.</p>
        </div>

        <div class="success-item">
            <img src="images/seven.jpg" alt="Success Story 7">
            <p><strong>Michael – Lost 40kg:</strong> From obese to completing his first marathon.</p>
        </div>

        <div class="success-item">
            <img src="images/eight.jpg" alt="Success Story 8">
            <p><strong>Leena – Lost 22kg:</strong> Focused on strength training and protein meals.</p>
        </div>

        <div class="success-item">
            <img src="images/eleven.jpg" alt="Success Story 9">
            <p><strong>Hassan – Lost 28kg:</strong> Achieved balance with fitness + nutrition.</p>
        </div>

        <div class="success-item">
            <img src="images/final.jpg" alt="Success Story 10">
            <p><strong>Nisha – Lost 16kg:</strong> Proved that small, consistent steps lead to big results.</p>
        </div>
    </div>
</div>


   



</div>

<footer>
    &copy; 2025 FitZone. All rights reserved.
</footer>

</body>
</html>
