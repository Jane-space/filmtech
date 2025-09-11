<?php
// Start the session and destroy it to log the user out
session_start();
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session

// Redirect the user back to the login page
header("Location: login.php");
exit();
?>