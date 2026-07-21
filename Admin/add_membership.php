<?php
// Start output buffering
ob_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "fitzone fitness");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle adding membership
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phonenumber = trim($_POST['phonenumber']);
    $membershipplan = trim($_POST['membershipplan']);
    $expiration_date = $_POST['expiration_date'];
    $status = $_POST['status'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO membership_registration (fullname, email, phonenumber, membershipplan, expiration_date, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $fullname, $email, $phonenumber, $membershipplan, $expiration_date, $status);

    if ($stmt->execute()) {
        echo "<script>
                alert('New membership added successfully!');
                window.location.href = 'memberships_management.php';
              </script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// End output buffering and flush
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Membership | FitZone Fitness Center</title>
    <style>
        /* Red and Black Theme */
        .fitzone-body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #111;
            color: #fff;
            margin: 0;
            padding: 20px;
        }

        .fitzone-container {
            max-width: 550px;
            margin: 0 auto;
            background: #222;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.7);
        }

        .fitzone-header {
            color: #ff4747;
            text-align: center;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .fitzone-form-group {
            margin-bottom: 25px;
        }

        .fitzone-label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #ff4747;
            font-size: 16px;
        }

        .fitzone-input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ff4747;
            border-radius: 8px;
            background-color: #333;
            color: #fff;
            font-size: 16px;
        }

        .fitzone-input::placeholder {
            color: #aaa;
        }

        .fitzone-select {
            font-size: 16px;
        }

        .fitzone-submit-btn {
            padding: 16px 20px;
            background-color: #ff4747;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            font-size: 18px;
            transition: background 0.3s ease;
        }

        .fitzone-submit-btn:hover {
            background-color: #cc0000;
        }

        .fitzone-back-btn {
            background-color: #333;
            color: #fff;
            text-align: center;
            display: block;
            padding: 14px 18px;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            margin-top: 20px;
            transition: background 0.3s ease;
        }

        .fitzone-back-btn:hover {
            background-color: #555;
        }

        .fitzone-link {
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .fitzone-container {
                padding: 25px;
            }

            .fitzone-header {
                font-size: 24px;
            }

            .fitzone-submit-btn,
            .fitzone-back-btn {
                font-size: 16px;
            }
        }
    </style>
</head>
<body class="fitzone-body">
    <div class="fitzone-container">
        <h1 class="fitzone-header">Add Membership</h1>
        <form method="POST" action="">
            <div class="fitzone-form-group">
                <label for="fullname" class="fitzone-label">Full Name</label>
                <input type="text" name="fullname" placeholder="Enter full name" class="fitzone-input" required>
            </div>
            <div class="fitzone-form-group">
                <label for="email" class="fitzone-label">Email</label>
                <input type="email" name="email" placeholder="Enter email address" class="fitzone-input" required>
            </div>
            <div class="fitzone-form-group">
                <label for="phonenumber" class="fitzone-label">Phone Number</label>
                <input type="tel" name="phonenumber" placeholder="Enter phone number" class="fitzone-input" required>
            </div>
            <div class="fitzone-form-group">
                <label for="membershipplan" class="fitzone-label">Membership Plan</label>
                <select name="membershipplan" class="fitzone-select" required>
                    <option value="Standard">Standard Plan</option>
                    <option value="Professional">Professional Plan</option>
                    <option value="Ultimate">Ultimate Plan</option>
                </select>
            </div>
            <div class="fitzone-form-group">
                <label for="expiration_date" class="fitzone-label">Expiration Date</label>
                <input type="date" name="expiration_date" class="fitzone-input" required>
            </div>
            <div class="fitzone-form-group">
                <label for="status" class="fitzone-label">Status</label>
                <select name="status" class="fitzone-select" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="fitzone-submit-btn">Add Membership</button>
        </form>
        <a href="memberships_management.php" class="fitzone-back-btn">Back to Manage Memberships</a>
    </div>
</body>
</html>

<?php $conn->close(); ?>
