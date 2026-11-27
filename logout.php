<?php
session_start(); // Start the session

// Clear all session data
session_unset();
session_destroy();

// Redirect the user back to the login page
header('Location: login.php');
exit();
?>