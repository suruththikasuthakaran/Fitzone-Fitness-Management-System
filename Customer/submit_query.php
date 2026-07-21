<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

// Establish a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the user is logged in and has a valid session user_id
if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
} else {
    $customer_id = $_SESSION['user_id'];
}

// Handle query submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_query'])) {
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO queries (customer_id, name, email, phone, inquiry_type, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $customer_id, $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['inquiry_type'], $_POST['message']);
    
    if ($stmt->execute()) {
        header("Location: submit_query.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch existing queries and replies for the customer
$sql = "SELECT * FROM queries WHERE customer_id = '$customer_id'";
$result = $conn->query($sql);

if (!$result) {
    echo "Error retrieving queries: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit and View Queries</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #222222;
            background: url('../assets/common/profile-5.png') no-repeat center center/cover;
            color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            background-color: #333;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.5);
        }
        h2 {
            font-size: 24px;
            color: #e74c3c;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            width: 98%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        label {
            font-weight: bold;
            color: #ecf0f1;    
        }
        input[type="text"], input[type="email"], input[type="tel"], select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #555;
            border-radius: 4px;
            background-color: #444;
            color: #fff;
        }
        button {
            padding: 10px;
            background-color: #e74c3c;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #c0392b;
        }
        .back-button {
            background-color: #7f8c8d;
            margin-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #555;
            padding: 8px;
        }
        th {
            background-color: #444;
            color: #ecf0f1;
        }
        td {
            color: #f5f5f5;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Query Submission Form -->
    <h2>Submit a Query</h2>
    <form action="submit_query.php" method="POST">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone:</label>
        <input type="tel" id="phone" name="phone" required>

        <label for="inquiry_type">Inquiry Type:</label>
        <select id="inquiry_type" name="inquiry_type" required>
            <option value="" disabled selected>Select inquiry type</option>
            <option value="general">General Inquiry</option>
            <option value="membership">Membership Inquiry</option>
            <option value="services">Services Inquiry</option>
            <option value="other">Other</option>
        </select>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <button type="submit" name="submit_query">Submit Query</button>
    </form>

    <!-- Display Queries and Replies -->
    <h2>View Admin Replies</h2>
    <table>
        <tr>
            <th>Inquiry Type</th>
            <th>Message</th>
            <th>Admin Reply 1</th>
            <th>Admin Reply 2</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($query = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($query['inquiry_type']); ?></td>
                    <td><?php echo htmlspecialchars($query['message']); ?></td>
                    <td><?php echo !empty($query['reply1']) ? htmlspecialchars($query['reply1']) : "No reply yet"; ?></td>
                    <td><?php echo !empty($query['reply2']) ? htmlspecialchars($query['reply2']) : "No reply yet"; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No queries found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- Back Button -->
    <button onclick="window.location.href='customer_profile.php'" class="back-button">Back</button>
</div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
