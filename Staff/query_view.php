<?php
// Database connection
$servername = "localhost";
$username = "root"; // Update with your database username
$password = ""; // Update with your database password
$dbname = "fitzone fitness";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle the reply submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_submit'])) {
    $query_id = $_POST['query_id'];
    $reply2 = $_POST['reply2'];
    
    // Update the reply2 field for the specific query
    $sql = "UPDATE queries SET reply2 = '$reply2', replied_at = NOW() WHERE id = $query_id";
    $conn->query($sql);
    
    // Redirect back to the staff panel after submitting the reply
    header("Location: staff_panel.html");
    exit();
}

// Fetch all queries for viewing
$sql = "SELECT * FROM queries";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Query View | FitZone Fitness Center</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }

        h2 {
            color: #f44336;
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #444;
        }

        th {
            background-color: #f44336;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #2c2c2c;
        }

        tr:hover {
            background-color: #444;
        }

        button {
            color: white;
            background-color: #f44336;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #d32f2f;
        }

        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: #333;
            color: white;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        .back-btn button {
            background-color: #6c757d;
        }

        .back-btn button:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Inquiry Queries</h2>

    <!-- Display Queries -->
    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Inquiry Type</th>
            <th>Message</th>
            <th>Reply 1</th>
            <th>Reply 2</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['inquiry_type']; ?></td>
                <td><?php echo $row['message']; ?></td>
                <td><?php echo $row['reply1'] ? $row['reply1'] : "No reply yet"; ?></td>
                <td><?php echo $row['reply2'] ? $row['reply2'] : "No reply yet"; ?></td>
                <td>
                    <!-- Form to submit reply in reply2 -->
                    <form action="query_view.php" method="POST">
                        <input type="hidden" name="query_id" value="<?php echo $row['id']; ?>">
                        <textarea name="reply2" placeholder="Enter reply for Reply 2" required></textarea>
                        <button type="submit" name="reply_submit">Submit Reply</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <!-- Back Button -->
    <div class="back-btn">
        <button onclick="window.location.href='staff_panel.html'">Back</button>
    </div>
</div>

</body>
</html>

<?php
// Close database connection
$conn->close();
?>
