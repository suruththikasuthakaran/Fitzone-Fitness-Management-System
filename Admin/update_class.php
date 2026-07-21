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
    $name = $_POST['name'];
    $description = $_POST['description'];
    $classdate = $_POST['classdate'];
    $classtime = $_POST['classtime'];

    // Prepared statement for security
    $stmt = $conn->prepare("UPDATE classes SET name = ?, description = ?, classdate = ?, classtime = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $description, $classdate, $classtime, $class_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: classes_management.php");
exit;
?>
