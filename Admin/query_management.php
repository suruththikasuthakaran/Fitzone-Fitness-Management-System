<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

// Check for session validation (uncomment if needed for admin authentication)
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin_login.php");
//     exit();
// }

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query_id = $_POST['query_id'];
    $reply1 = $_POST['reply1'];
    $reply2 = $_POST['reply2'];

    // Update query with both replies (reply1 and reply2)
    $sql = "UPDATE queries SET reply1 = ?, reply2 = ?, replied_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $reply1, $reply2, $query_id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: query_management.php");
    exit();
}

$sql = "SELECT * FROM queries";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Queries</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            background: url('../assets/Admin_images/admin8.jpg') no-repeat center center/cover;
            color: #fff;
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #f44336;
        }
        table {
            width: 100%;
            max-width: 900px;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #333;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #f44336;
        }
        th {
            background-color: #f44336;
            color: white;
        }
        td {
            color: #ddd;
        }
        tr:nth-child(even) {
            background-color: #444;
        }
        tr:nth-child(odd) {
            background-color: #333;
        }
        tr:hover {
            background-color: #555;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #f44336;
            border-radius: 4px;
            resize: vertical;
        }
        button {
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #d32f2f;
        }
        .back-button {
            margin-top: 20px;
            padding: 8px 12px;
            background-color: #7f8c8d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        .back-button:hover {
            background-color: #95a5a6;
        }
    </style>
</head>
<body>
    <div>
        <h2>Manage Customer Queries</h2>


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
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Inquiry Type</th>
                <th>Message</th>
                <th>Reply 1</th>
                <th>Reply 2</th>
                <th>Action</th>
            </tr>
            <?php while($query = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $query['id']; ?></td>
                    <td><?php echo htmlspecialchars($query['name']); ?></td>
                    <td><?php echo htmlspecialchars($query['email']); ?></td>
                    <td><?php echo htmlspecialchars($query['phone']); ?></td>
                    <td><?php echo htmlspecialchars($query['inquiry_type']); ?></td>
                    <td><?php echo htmlspecialchars($query['message']); ?></td>
                    <td><?php echo htmlspecialchars($query['reply1']); ?></td>
                    <td><?php echo htmlspecialchars($query['reply2']); ?></td>
                    <td>
                        <form action="query_management.php" method="POST">
                            <input type="hidden" name="query_id" value="<?php echo $query['id']; ?>">
                            <textarea name="reply1" rows="2"><?php echo htmlspecialchars($query['reply1']); ?></textarea>
                            <textarea name="reply2" rows="2"><?php echo htmlspecialchars($query['reply2']); ?></textarea>
                            <button type="submit">Reply</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a href="adminpanel.html" class="back-button">Back to Panel</a>
    </div>
</body>
</html>

<?php
$conn->close();
?>


