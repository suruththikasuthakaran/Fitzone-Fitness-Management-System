<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'fitzone fitness'); // Adjust these parameters as necessary

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $conn->real_escape_string(trim($_POST['fullname']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $phonenumber = $conn->real_escape_string(trim($_POST['phonenumber']));
    $membershipplan = $conn->real_escape_string(trim($_POST['membershipplan']));

    // Simple validation for email and phone number
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    if (!preg_match('/^[0-9]{10}$/', $phonenumber)) { // Adjust the regex as per your phone number format
        echo "Invalid phone number format. Please enter a 10-digit number.";
        exit;
    }

    // Insert data into the membership_registration table
    $sql = "INSERT INTO membership_registration (fullname, email, phonenumber, membershipplan) 
            VALUES ('$fullname', '$email', '$phonenumber', '$membershipplan')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to a success page or homepage after successful registration
        header("Location: success.html"); // Create a successed.html page for confirmation
        exit();
    } else {
        // Log error and show a friendly message
        error_log("Error: " . $conn->error);
        echo "An error occurred while processing your registration. Please try again later.";
    }
}

$conn->close();
?>
