<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone fitness");
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// Fetch all memberships with prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM membership_registration");
$stmt->execute();
$stmt->store_result();  // Store the result to fetch data

// Bind the result columns
$stmt->bind_result($id, $fullname, $email, $phonenumber, $membershipplan, $expiration_date, $status);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memberships Management | FitZone Fitness Center</title>
    <style>
        /* Basic CSS Styles */
        body {  
            background: url('../assets/common/membership-4.jpg') no-repeat center center/cover;
            font-family: Arial, sans-serif; 
            background-color: #2c2c2c;
            color: #fff;  
            margin: 0; 
            padding: 20px; 
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: #333; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); 
        }
        h1 { 
            color: #e74c3c; 
        }
        table { 
            width: 100%; 
            margin-top: 20px; 
            border-collapse: collapse; 
        }
        table, th, td { 
            border: 1px solid #e74c3c; 
            padding: 10px; 
            text-align: center; 
        }
        th { 
            background-color: #e74c3c; 
            color: #fff; 
        }
        .btn { 
            display: inline-block; 
            padding: 10px; 
            background-color: #e74c3c; 
            color: #fff; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none; 
            margin-bottom: 5px; 
        }
        .btn:hover { 
            background-color: #c0392b; 
        }
        .action-buttons { 
            display: flex; 
            flex-direction: column; 
            gap: 5px; 
            align-items: center; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Memberships Management </h1>
        <a href="add_membership.php" class="btn" style="margin-bottom: 15px;">Add Membership</a>
       
        <!-- Back Button -->
    <div style="margin-top: 30px;">
        <button onclick="window.location.href='adminpanel.html'" 
            style="padding: 10px 20px; font-size: 16px; background-color: #c0392b; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Back to Admin Panel
       </button>
    </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Membership Plan</th>
                <th>Expiration Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php 
            // Fetch rows and display them
            while ($stmt->fetch()): ?>
            <tr>
                <td><?php echo htmlspecialchars($id); ?></td>
                <td><?php echo htmlspecialchars($fullname); ?></td>
                <td><?php echo htmlspecialchars($email); ?></td>
                <td><?php echo htmlspecialchars($phonenumber); ?></td>
                <td><?php echo htmlspecialchars($membershipplan); ?></td>
                <td><?php echo htmlspecialchars($expiration_date); ?></td>
                <td><?php echo htmlspecialchars($status); ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="update_membership.php?id=<?php echo $id; ?>" class="btn">Update</a>
                        <a href="renewable_membership.php?id=<?php echo $id; ?>" class="btn">Renew</a>
                        <a href="delete_membership.php?id=<?php echo $id; ?>" class="btn" onclick="return confirm('Are you sure you want to delete this membership?');">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>

<?php 
// Close the prepared statement and database connection
$stmt->close();
$conn->close(); 
?>



