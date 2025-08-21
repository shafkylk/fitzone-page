<?php
session_start();        // Start the session
session_unset();        // Remove all session variables
session_destroy();      // Destroy the session

// Redirect to home page after logout
header("Location: ../index.php");
exit();
?>
