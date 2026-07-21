<?php
session_start(); // Start the session

// Check if the user is logged in
if (isset($_SESSION['username'])) {
    // Unset all session variables
    $_SESSION = array();

    // If using cookies to store session ID, delete the session cookie as well
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, 
            $params["path"], $params["domain"], 
            $params["secure"], $params["httponly"]);
    }

    // Destroy the session
    session_destroy();

    // Redirect to the login page or home page
    header("Location: index.html"); // Redirect to login page
    exit();
} else {
    // If the user is not logged in, redirect to the login page
    header("Location: index.html"); // Redirect to login page
    exit();
}
?>
