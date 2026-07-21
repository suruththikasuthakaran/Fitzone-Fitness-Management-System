<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: customerlogin.html");
    exit();
}

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Handle class update request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_class_id = $_POST['class_id'];

    // Update registered class for the customer
    $update_sql = "UPDATE registered_classes SET class_id = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ii", $new_class_id, $user_id);
    if ($stmt->execute()) {
        $success = "Class updated successfully!";
    } else {
        $error = "Error updating class.";
    }
    $stmt->close();
}

// Fetch currently registered class
$current_class = "Not Registered"; // Default
$current_sql = "SELECT fc.class_name FROM registered_classes rc
                JOIN fitness_classes fc ON rc.class_id = fc.id
                WHERE rc.user_id = ?";
$stmt = $conn->prepare($current_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($class_name);
if ($stmt->fetch()) {
    $current_class = $class_name;
}
$stmt->close();

// Fetch all available classes (optional, if you still want to load from the database)
$classes_sql = "SELECT id, class_name FROM fitness_classes";
$classes_result = $conn->query($classes_sql);

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Fitness Class</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #111;
            background: url('../assets/common/profile-4.png') no-repeat center center/cover;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #222;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 10px #e74c3c;
        }

        h2 {
            text-align: center;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        label, select {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }

        select {
            padding: 10px;
            border-radius: 5px;
            border: none;
            height: 40px;
            max-height: 150px;
            overflow-y: auto;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .message {
            text-align: center;
            margin-top: 15px;
        }

        .success {
            color: #2ecc71;
        }

        .error {
            color: #e74c3c;
        }

        .back-button {
            display: block;
            width: 95%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            margin-top: 12px;
            text-decoration: none;
            font-size: 16px;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Change My Class</h2>

        <p><strong>Current Class:</strong> <?php echo isset($current_class) ? $current_class : "Not Registered"; ?></p>

        <form method="POST">
            <label for="class_id">Select New Class:</label>
            <select name="class_id" required>
                <!-- Pre-defined classes -->
                <option value="1">Yoga</option>
                <option value="2">Cardio</option>
                <option value="3">Boxing</option>

                <!-- Dynamic classes (optional) -->
                <?php while ($row = $classes_result->fetch_assoc()) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['class_name']); ?>
                    </option>
                <?php } ?>
            </select>
            <input type="submit" value="Update Class">
        </form>

        <div class="message">
            <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        </div>

        <a href="customer_profile.php" class="back-button">Back to Profile</a>
    </div>
</body>
</html>
