<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management | FitZone Fitness Center</title>
    <style>
        /* Same CSS from your code - unchanged */
        body {
            background: url('../assets/common/user-1.jpg') no-repeat center center fixed; 
            background-size: cover;
            background-color: #212121; 
            color: #f1f1f1; 
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 650px;
            background: #1c1c1c; 
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease-in-out;
            overflow-y: auto;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2, h3 {
            color: #e74c3c;
            text-align: center;
        }
        .btn {
            padding: 12px 20px;
            margin: 8px;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .btn-dashboard { background-color: #e74c3c; color: #fff; }
        .btn-add { background-color: #c0392b; color: #fff; }
        .btn-view { background-color: #8e44ad; color: #fff; }
        .btn-update { background-color: #f39c12; color: #fff; }
        .btn-delete { background-color: #d35400; color: #fff; }
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        input[type="text"], input[type="number"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #bdc3c7;
        }
        input:focus {
            border-color: #e74c3c;
            outline: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
        }
        th {
            background-color: #e74c3c;
            color: white;
        }
        tr:nth-child(even) { background-color: #333; }
        tr:hover { background-color: #444; }
        .section { display: none; }
    </style>
    <script>
        function showSection(sectionId) {
            document.querySelectorAll('.section').forEach(s => s.style.display = 'none');
            document.getElementById(sectionId).style.display = 'block';
        }
    </script>
</head>
<body>
    <div class="container">
        <button class="btn btn-dashboard" onclick="location.href='adminpanel.html'">ADMIN PANEL</button>
        <h2>Manage Users</h2>

        <button class="btn btn-add" onclick="showSection('addSection')">Add User</button>
        <button class="btn btn-view" onclick="showSection('viewSection')">View Users</button>
        
        <button class="btn btn-delete" onclick="showSection('deleteSection')">Delete User</button>

        <!-- Add User -->
        <div id="addSection" class="section">
            <h3>Add New User</h3>
            <form action="user_management.php" method="POST">
                <div class="form-group"><label>Name:</label><input type="text" name="name" required></div>
                <div class="form-group"><label>Age:</label><input type="number" name="age" required></div>
                <div class="form-group"><label>Email:</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Phone:</label><input type="text" name="phone"></div>
                <div class="form-group"><label>Address:</label><input type="text" name="address"></div>
                <button type="submit" name="add_user" class="btn btn-add">Add User</button>
            </form>
        </div>

        <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

        <!-- View Users -->
        <div id="viewSection" class="section">
            <h3>Current Users</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Phone</th><th>Address</th></tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM register");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['age']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['address']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Update User -->
        <div id="updateSection" class="section">
            <h3>Update User</h3>
            <form action="user_management.php" method="POST">
                <div class="form-group"><label>User ID:</label><input type="number" name="id" required></div>
                <div class="form-group"><label>New Name:</label><input type="text" name="name"></div>
                <div class="form-group"><label>New Age:</label><input type="number" name="age"></div>
                <div class="form-group"><label>New Email:</label><input type="email" name="email"></div>
                <div class="form-group"><label>New Phone:</label><input type="text" name="phone"></div>
                <div class="form-group"><label>New Address:</label><input type="text" name="address"></div>
                <button type="submit" name="update_user" class="btn btn-update">Update User</button>
            </form>
        </div>

        <!-- Delete User -->
        <div id="deleteSection" class="section">
            <h3>Delete User</h3>
            <form action="user_management.php" method="POST">
                <div class="form-group"><label>User ID:</label><input type="number" name="id" required></div>
                <button type="submit" name="delete_user" class="btn btn-delete">Delete User</button>
            </form>
        </div>

        <!-- Update User -->

    <h3>Update User</h3>
    
    <!-- Step 1: Get User by ID -->
    <form method="POST" action="user_management.php#updateSection">
        <div class="form-group">
            <label>User ID:</label>
            <input type="number" name="search_id" required>
        </div>
        <button type="submit" name="search_user" class="btn btn-view">Search</button>
    </form>

    <?php
    // Step 2: Display user info if found
    if (isset($_POST['search_user'])) {
        $search_id = $_POST['search_id'];
        $result = $conn->query("SELECT * FROM register WHERE id = $search_id");

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            ?>

            <!-- Fill form with fetched data -->
            <form method="POST" action="user_management.php#updateSection">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Age:</label>
                    <input type="number" name="age" value="<?php echo htmlspecialchars($user['age']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone:</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <div class="form-group">
                    <label>Address:</label>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
                </div>
                <button type="submit" name="update_user" class="btn btn-update">Update User</button>
            </form>

            <?php
        } else {
            echo "<p style='color:red;'>No user found with ID: " . htmlspecialchars($search_id) . "</p>";
        }
    }

    // Step 3: Update user information
    if (isset($_POST['update_user'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $age = $_POST['age'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];

        // Prepare SQL update query
        $stmt = $conn->prepare("UPDATE register SET name = ?, age = ?, email = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->bind_param("sisssi", $name, $age, $email, $phone, $address, $id);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>User information updated successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error updating user information.</p>";
        }

        $stmt->close();
    }
    ?>

</div>
    </div>
</body>
</html>






<?php
// This part handles form submissions before HTML output

$conn = new mysqli('localhost', 'root', '', 'fitzone fitness');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add User
if (isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO register (name, age, email, phone, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $age, $email, $phone, $address);

    if ($stmt->execute()) {
        echo "<script>alert('User added successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
//


// Handle Delete User
if (isset($_POST['delete_user'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM register WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('User deleted successfully');</script>";
    } else {
        echo "<script>alert('Delete error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>
