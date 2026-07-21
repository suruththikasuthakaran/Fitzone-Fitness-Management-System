<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'fitzone fitness');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve user ID to delete
$id = $_POST['id'];

// Prepare and bind the SQL statement to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM register WHERE id = ?");
$stmt->bind_param("i", $id);  // "i" for integer type

// Execute the prepared statement
if ($stmt->execute()) {
    echo "User deleted successfully";
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Redirect back to manage_users.php
header("Location: user_management.php");
exit;
?>
