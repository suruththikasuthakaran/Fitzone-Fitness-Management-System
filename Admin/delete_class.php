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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = $_POST['class_id'];

    // Use prepared statement to avoid SQL injection
    $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: classes_management.php");
exit;
?>
