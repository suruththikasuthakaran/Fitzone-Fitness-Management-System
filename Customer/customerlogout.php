<?php
// Start the session
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session if it exists
if (session_id() !== "" || isset($_COOKIE[session_name()])) {
    // Clear session cookie
    setcookie(session_name(), '', time() - 3600, '/'); // Expire the session cookie
    session_destroy(); // Destroy the session data
}

// Redirect to login page
header("Location: index.html");
exit(); // Ensure no further code executes
?>
