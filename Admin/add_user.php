<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'fitzone fitness');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$name = $_POST['name'];
$age = $_POST['age'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];

// Prepare and bind the SQL statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO register (name, age, email, phone, address) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sisss", $name, $age, $email, $phone, $address);

// Execute the prepared statement
if ($stmt->execute()) {
    echo "User added successfully";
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
