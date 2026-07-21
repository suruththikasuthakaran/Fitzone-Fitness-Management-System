<?php
// Database connection details
$servername = "localhost";
$username = "root";  // Change if you have a different username
$password = "";      // Change if you have a password set
$dbname = "fitzone fitness";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize input data
    $name = $conn->real_escape_string($_POST['name']);
    $age = (int)$_POST['age'];
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $password = $_POST['password'];  // Get the password

    // Prepare the SQL query with placeholders to avoid SQL injection
    $stmt = $conn->prepare("INSERT INTO register (name, age, email, phone, address, password) 
    VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $name, $age, $email, $phone, $address, $password);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to customer page (you can replace it with another page as needed)
        header("Location: customerlogin.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
