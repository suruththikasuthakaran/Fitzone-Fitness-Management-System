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

// Initialize search variable
$searchTerm = '';

// Check if the search form was submitted
if (isset($_POST['search'])) {
    $searchTerm = $conn->real_escape_string($_POST['searchTerm']);
    
    // Modify query to search by name, email, or phone
    $sql = "SELECT * FROM register WHERE name LIKE '%$searchTerm%' OR email LIKE '%$searchTerm%' OR phone LIKE '%$searchTerm%'";
} else {
    // Default query to fetch all customers
    $sql = "SELECT * FROM register";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Details | FitZone Fitness Center</title>
    <style>
        body {
            background-color: #111;
            background: url('../assets/common/profile-7.png') no-repeat center center/cover;
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background-color: #222;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #f44336; /* Red color for heading */
        }

        .back-btn {
            color: #f44336;
            font-size: 18px;
            text-decoration: none;
            padding: 10px 15px;
            background-color: #222;
            border: 1px solid #f44336;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background-color: #f44336;
            color: #fff;
        }

        .search-form input[type="text"] {
            padding: 10px;
            width: 80%;
            border-radius: 5px;
            border: 1px solid #f44336;
            background-color: #333;
            color: #fff;
        }

        .search-form button {
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #f44336;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .search-form button:hover {
            background-color: #d32f2f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #444;
        }

        th {
            background-color: #f44336;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #333;
        }

        tr:hover {
            background-color: #444;
        }

    </style>
</head>
<body>

<a href="staff_panel.html" class="back-btn">Back to Staff Panel</a>

<div class="container">
    <h2>Customer Details</h2>

    <!-- Search Form -->
    <form method="POST" action="customer_details.php" class="search-form" style="margin-bottom: 20px;">
        <input type="text" name="searchTerm" placeholder="Search by name, email, or phone" value="<?php echo htmlspecialchars($searchTerm); ?>" required>
        <button type="submit" name="search">Search</button>
    </form>

    <!-- Display Customer Details -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['age']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>

<?php
// Close database connection
$conn->close();
?>
