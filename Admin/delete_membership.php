<?php
// Start output buffering
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone fitness");
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// Initialize message
$message = "";

// Check if an ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    // Delete the membership
    $sql = "DELETE FROM membership_registration WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ Membership deleted successfully!";
    } else {
        $message = "❌ Error deleting membership: " . $conn->error;
    }
} else {
    $message = "⚠️ No membership ID provided.";
}

// Redirect after 3 seconds
header("Refresh: 3; url=memberships_management.php");

// Close the connection
$conn->close();

// End output buffering and flush output
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Membership | FitZone Fitness Center</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #000;
            background: url('../assets/common/add1.jpg') no-repeat center center/cover;
            color: #ff3c3c;
            margin: 0;
            padding: 40px 20px;
            text-align: center;
        }

        .message {
            font-size: 1.2rem;
            padding: 20px;
            background-color: #1a1a1a;
            border: 2px solid #ff3c3c;
            border-radius: 10px;
            display: inline-block;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background-color: #ff3c3c;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #e60000;
        }

        .back-btn {
            background-color: #555;
        }

        .back-btn:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
    <div class="message">
        <?php echo $message; ?>
    </div><br>
    <a href="memberships_management.php" class="btn back-btn">Back to Manage Memberships</a>
</body>
</html>
