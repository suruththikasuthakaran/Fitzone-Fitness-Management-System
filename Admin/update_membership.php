<?php
// Start output buffering
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone fitness");
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

$message = "";

// Check if an ID is provided in the URL (query parameter)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);  // Ensure the ID is an integer

    // Fetch current membership details
    $sql = "SELECT * FROM membership_registration WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 0) {
        die("Membership not found.");
    }
    
    $membership = $result->fetch_assoc();

    // Handle update membership when form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $phonenumber = $_POST['phonenumber'];
        $membershipplan = $_POST['membershipplan'];
        $expiration_date = $_POST['expiration_date'];
        $status = $_POST['status'];

        $sql = "UPDATE membership_registration 
                SET fullname='$fullname', 
                    email='$email', 
                    phonenumber='$phonenumber', 
                    membershipplan='$membershipplan', 
                    expiration_date='$expiration_date', 
                    status='$status' 
                WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            $message = "✅ Membership updated successfully!";
            header("Refresh: 2; url=memberships_management.php");
            exit();
        } else {
            $message = "❌ Error updating membership: " . $conn->error;
        }
    }
} else {
    // If no ID is provided, show an error and stop the script
    die("No membership ID provided.");
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Membership - FitZone</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background  padding: 20px; 
            background: url('../assets/Admin_images/admin5.jpg') no-repeat center center/cover;
            color: #ff3c3c;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: 0 auto;
            background-color: #111;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
        }

        h1 {
            text-align: center;
            color: #ff3c3c;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #ff5757;
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ff3c3c;
            background-color: #222;
            color: #fff;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .btn {
            padding: 10px 20px;
            background-color: #ff3c3c;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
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

        .message {
            text-align: center;
            margin-bottom: 20px;
            color: #ffeb3b;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Membership</h1>
        
        <?php if (!empty($message)) { echo "<div class='message'>$message</div>"; } ?>

        <form method="POST" action="update_membership.php?id=<?php echo $id; ?>">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($membership['fullname']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($membership['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phonenumber">Phone Number</label>
                <input type="tel" name="phonenumber" value="<?php echo htmlspecialchars($membership['phonenumber']); ?>" required>
            </div>
            <div class="form-group">
                <label for="membershipplan">Membership Plan</label>
                <select name="membershipplan" required>
                    <option value="Standard" <?php echo ($membership['membershipplan'] == 'Standard') ? 'selected' : ''; ?>>Standard Plan</option>
                    <option value="Professional" <?php echo ($membership['membershipplan'] == 'Professional') ? 'selected' : ''; ?>>Professional Plan</option>
                    <option value="Ultimate" <?php echo ($membership['membershipplan'] == 'Ultimate') ? 'selected' : ''; ?>>Ultimate Plan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="expiration_date">Expiration Date</label>
                <input type="date" name="expiration_date" value="<?php echo htmlspecialchars($membership['expiration_date']); ?>" required>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" required>
                    <option value="Active" <?php echo ($membership['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                    <option value="Inactive" <?php echo ($membership['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn">Update Membership</button>
            <a href="memberships_management.php" class="btn back-btn">Back to Manage Memberships</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
