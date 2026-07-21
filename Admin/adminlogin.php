<?php
session_start();

// Database connection
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "fitzone fitness";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form inputs
$username = $_POST['username'];
$password = $_POST['password'];

// Prepare and execute SQL
$sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$stmt->store_result(); // Important

if ($stmt->num_rows === 1) {
    // Successful login
    $_SESSION['admin_username'] = $username;
    header("Location: adminpanel.html"); // Redirect to admin panel
    exit();
} else {
    // Failed login
    echo "<script>
        alert('Invalid username or password. Please try again.');
        window.location.href = 'index.html'; // Your login form file
    </script>";
}

// Close connections
$stmt->close();
$conn->close();
?>
