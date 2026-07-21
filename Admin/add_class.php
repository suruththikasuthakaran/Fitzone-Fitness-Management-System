<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and assign input values
    $name = $_POST['name'];
    $description = $_POST['description'];
    $classdate = $_POST['classdate'];
    $classtime = $_POST['classtime'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO classes (name, description, classdate, classtime) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $description, $classdate, $classtime);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Redirect to the management page
header("Location: classes_management.php");
exit;
?>
