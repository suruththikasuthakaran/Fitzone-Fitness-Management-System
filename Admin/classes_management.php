<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all classes
$sql = "SELECT * FROM classes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes Management | FitZone Fitness Center</title>
    <style>
    /* Base Styles */
    body {
        background-color: #111;
        background: url('../assets/Admin_images/admin5.jpg') no-repeat center center/cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
        margin: 0;
        padding: 20px;
    }

    h1 {
        text-align: center;
        color: #ff3c3c;
        font-size: 2.4em;
        margin-bottom: 30px;
    }

    /* Back Button */
    .back-btn {
        color: #fff;
        background-color: #c0392b;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 15px;
        transition: background-color 0.3s ease;
        display: inline-block;
        margin-bottom: 25px;
    }

    .back-btn:hover {
        background-color: #e74c3c;
    }

    /* Form Styles */
    form {
        margin: 0 auto 30px;
        max-width: 700px;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        background-color: #1e1e1e;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 12px rgba(255, 0, 0, 0.4);
    }

    input[type="text"],
    input[type="date"],
    input[type="time"] {
        padding: 12px;
        font-size: 14px;
        width: 100%;
        border: 1px solid #555;
        border-radius: 5px;
        background-color: #2c2c2c;
        color: #fff;
    }

    input:focus {
        border-color: #ff3c3c;
        outline: none;
        box-shadow: 0 0 5px rgba(255, 60, 60, 0.6);
    }

    /* Buttons */
    .btn {
        color: #fff;
        background-color: #e74c3c;
        border: none;
        padding: 10px 20px;
        font-size: 14px;
        cursor: pointer;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        text-transform: uppercase;
    }

    .btn:hover {
        background-color: #ff3c3c;
    }

    /* Table Styles */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background-color: #1e1e1e;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
    }

    th, td {
        padding: 15px;
        text-align: center;
        font-size: 15px;
    }

    th {
        background-color: #ff3c3c;
        color: #fff;
    }

    td {
        border-bottom: 1px solid #333;
    }

    tr:hover {
        background-color: #2a2a2a;
    }

    /* Inline Forms */
    form[action="delete_class.php"],
    form[action="update_class.php"] {
        display: inline-block;
        margin: 5px 0;
    }

    form[action="update_class.php"] input[type="text"],
    form[action="update_class.php"] input[type="date"],
    form[action="update_class.php"] input[type="time"] {
        width: 100px;
        background-color: #2c2c2c;
        color: #fff;
        margin-bottom: 5px;
    }

    /* Action Buttons */
    .btn-delete {
        background-color: #c0392b;
    }

    .btn-delete:hover {
        background-color: #ff1a1a;
    }

    .btn-update {
        background-color: #27ae60;
    }

    .btn-update:hover {
        background-color: #2ecc71;
    }
    </style>
</head>
<body>
    <!-- Back Button -->
    <a href="adminpanel.html" class="back-btn">Back to Admin Panel</a>

    <h1>Manage Classes</h1>

    <!-- Add Class Form -->
    <form method="POST" action="add_class.php">
        <input type="text" name="name" placeholder="Class Name" required>
        <input type="text" name="description" placeholder="Class Description" required>
        <input type="date" name="classdate" required>
        <input type="time" name="classtime" required>
        <button type="submit" class="btn">Add Class</button>
    </form>

    <!-- Display Classes -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Date</th>
            <th>Time</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['classdate']; ?></td>
            <td><?php echo $row['classtime']; ?></td>
            <td>
                <form method="POST" action="delete_class.php">
                    <input type="hidden" name="class_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="btn btn-delete">Delete</button>
                </form>
                <form method="POST" action="update_class.php">
                    <input type="hidden" name="class_id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                    <input type="text" name="description" value="<?php echo $row['description']; ?>" required>
                    <input type="date" name="classdate" value="<?php echo $row['classdate']; ?>" required>
                    <input type="time" name="classtime" value="<?php echo $row['classtime']; ?>" required>
                    <button type="submit" class="btn btn-update">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php $conn->close(); ?>
