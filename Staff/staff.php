<?php
// Start the session to store session variables
session_start();

// Include the database configuration file
include("../config.php");

// Retrieve username and password from POST request
$username = $_POST["username"];
$password = $_POST["password"];

// Prepare SQL query to check if the username exists
$sql = "SELECT id, username, password FROM staff WHERE username = ?";

// Prepare the statement to avoid SQL injection
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);

// Execute the query
$stmt->execute();

// Store the result
$stmt->store_result();

// Check if the username exists
if ($stmt->num_rows > 0) {
    // Bind result to variables
    $stmt->bind_result($id, $stored_username, $stored_password);
    $stmt->fetch();

    // Compare passwords directly (plain text check)
    if ($password === $stored_password) {
        // Set session variable
        $_SESSION['user'] = $username;

        // Redirect to the staff panel
        header("Location: staff_panel.html");
        exit;
    } else {
        echo "❌ Invalid password. Please try again.";
    }
} else {
    echo "❌ No account found with that username.";
}

// Close resources
$stmt->close();
$conn->close();
?>
