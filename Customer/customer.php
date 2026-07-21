<?php
session_start();

// Database connection details
$servername = "localhost";
$username = "root";  // Change if you have a different username
$password = "";      // Change if you have a password set
$dbname = "fitzone fitness";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $input_password = $_POST['password'];  // Get the password from the form

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, name, password FROM register WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    // Bind the result to variables
    $stmt->bind_result($id, $name, $password);

    if ($stmt->fetch()) {
        // Compare the password
        if ($input_password === $password) {
            // Valid customer and correct password
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header("Location: customer_profile.php");
            exit();
        } else {
            // Incorrect password
            echo "<script>
                alert('Incorrect password. Please try again.');
                window.location.href = 'customerlogin.html';
            </script>";
            exit();
        }
    } else {
        // Invalid email
        echo "<script>
            alert('Invalid email address. Please register first.');
            window.location.href = 'customerlogin.html';
        </script>";
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
