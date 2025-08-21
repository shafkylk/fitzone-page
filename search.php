<?php
include 'db.php'; // make sure db.php connects to your database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - FitZone</title>
    <link rel="stylesheet" href="../css/search.css"> <!-- 🔗 link CSS -->
</head>
<body>

<header>
    <nav class="navbar">
        <a href="../index.php" class="logo">FitZone</a>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../services.php">Services</a></li>
            <li><a href="../about.html">About</a></li>
            <li><a href="../contact.html">Contact</a></li>
        </ul>
    </nav>
</header>

<main class="results-container">
<?php
if (isset($_GET['query'])) {
    $query = strtolower(trim($_GET['query']));

    // 🔑 Keyword → Service page mapping
    $pages = [
        "personal training" => "../services/personal_training.php",
        "online coaching"   => "../services/online_coaching.php",
        "nutrition plan"    => "../services/nutrition_plan.php",
        "group classes"     => "../services/group_classes.php"
    ];

    // Redirect if keyword matches
    foreach ($pages as $keyword => $page) {
        if (strpos($query, $keyword) !== false) {
            header("Location: $page");
            exit();
        }
    }

    // Database search
    $queryEscaped = mysqli_real_escape_string($conn, $query);
    $sql = "SELECT * FROM services 
            WHERE name LIKE '%$queryEscaped%' 
            OR description LIKE '%$queryEscaped%'";
    $result = mysqli_query($conn, $sql);

    echo "<h2>Search Results for: " . htmlspecialchars($query) . "</h2>";

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='result-card'>";
            echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
            echo "<p>" . htmlspecialchars($row['description']) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p class='no-results'>No results found.</p>";
    }
} // ✅ this closes the main if
?>
</main>

</body>
</html>
