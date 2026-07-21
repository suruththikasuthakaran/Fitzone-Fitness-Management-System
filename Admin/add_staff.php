<?php
$conn = new mysqli('localhost', 'root', '', 'fitzone fitness');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get input data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$type = $_POST['type'];

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO staffs (name, email, phone, type) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $type); // "ssss" means four string parameters

// Execute the query
if ($stmt->execute()) {
    echo "New staff added successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close(); // Close the prepared statement
$conn->close(); // Close the database connection
?>
