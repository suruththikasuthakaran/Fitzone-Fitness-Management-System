<?php
$conn = new mysqli('localhost', 'root', '', 'fitzone fitness'); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM `staffs` WHERE id = ?");
$stmt->bind_param("i", $id); // "i" means the parameter is an integer

// Execute the query
if ($stmt->execute()) {
    echo "Staff deleted successfully!";
} else {
    echo "Error deleting staff: " . $stmt->error;
}

$stmt->close(); // Close the prepared statement
$conn->close(); // Close the database connection
?>
