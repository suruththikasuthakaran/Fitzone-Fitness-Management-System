<?php
// Start output buffering
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone fitness");
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// Check if an ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Handle renewal when the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $new_expiration_date = $_POST['new_expiration_date'];

        // Use a prepared statement to update the expiration date safely
        $stmt = $conn->prepare("UPDATE membership_registration SET expiration_date=? WHERE id=?");
        $stmt->bind_param("si", $new_expiration_date, $id); // "si" means string for expiration_date and integer for id
        
        if ($stmt->execute()) {
            echo "Membership renewed successfully!";
            header("Refresh: 2; url=memberships_management.php"); // Redirect after 2 seconds
            exit();
        } else {
            echo "Error renewing membership: " . $stmt->error;
        }
        
        $stmt->close(); // Close the prepared statement
    }
} else {
    die("No membership ID provided.");
}

// End output buffering
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renew Membership - FitZone Fitness Center</title>
    <style>
        /* Red and Black Theme CSS Styles */
        body { 
            font-family: Arial, sans-serif; 
            background-color: #1a1a1a; 
            background: url('../assets/Admin_images/admin5.jpg') no-repeat center center/cover;
            color: #fff; 
            margin: 0; 
            padding: 20px; 
        }
        .container { 
            max-width: 400px; 
            margin: 0 auto; 
            background: #e74c3c; /* Red background */
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); 
        }
        h1 { 
            color: #fff; 
            text-align: center;
        }
        .form-group { 
            margin-bottom: 15px; 
        }
        label { 
            display: block; 
            margin-bottom: 5px; 
            color: #fff;
        }
        input[type="date"] { 
            width: 100%; 
            padding: 8px; 
            box-sizing: border-box; 
            border: none;
            border-radius: 4px; 
            background-color: #333; /* Dark background for input */
            color: #fff; /* White text in input */
        }
        .btn { 
            padding: 10px; 
            background-color: #c0392b; /* Dark red */
            color: #fff; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            width: 100%; /* Full-width button */
        }
        .btn:hover { 
            background-color: #e74c3c; /* Lighter red on hover */
        }
        .back-btn { 
            padding: 10px; 
            background-color: #7f8c8d; /* Dark gray */
            color: #fff; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-align: center; 
            display: block; /* Center the back button */
            margin-top: 10px;
        }
        .back-btn:hover { 
            background-color: #95a5a6; /* Lighter gray on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Renew Membership</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label for="new_expiration_date">New Expiration Date</label>
                <input type="date" name="new_expiration_date" required>
            </div>
            <button type="submit" class="btn">Renew Membership</button>
            <a href="memberships_management.php" class="back-btn">Back to Manage Memberships</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
