<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management | FitZone Fitness Center</title>
    <style>
        body {
            background: url('../assets/Admin_images/admin6.jpg') no-repeat center center/cover;
            font-family: Arial, sans-serif;
            color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 700px;
            background: #1e1e1e;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.4);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #ff3333;
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .btn {
            padding: 12px 20px;
            margin: 8px 5px;
            font-size: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(255, 0, 0, 0.2);
        }

        .btn-add {
            background-color: #ff3333;
            color: #fff;
        }

        .btn-update {
            background-color: #c0392b;
            color: #fff;
        }

        .btn-delete {
            background-color: #900c3f;
            color: #fff;
        }

        .btn-dashboard {
            background-color: #2c2c2c;
            color: #ff3333;
            margin-bottom: 10px;
        }

        .form-group {
            margin: 15px 0;
        }

        label {
            font-size: 14px;
            color: #ccc;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #333;
            border-radius: 5px;
            background: #2c2c2c;
            color: #fff;
        }

        input:focus,
        select:focus {
            border-color: #ff3333;
            outline: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #ff3333;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #2a2a2a;
        }

        tr:hover {
            background-color: #333;
        }

        .section {
            display: none;
        }

        h3 {
            color: #ff3333;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>

    <script>
        function showSection(sectionId) {
            const sections = ['addSection', 'viewSection', 'updateSection', 'deleteSection'];
            sections.forEach(id => document.getElementById(id).style.display = 'none');
            document.getElementById(sectionId).style.display = 'block';
        }

        function fetchStaffDetails() {
            const staffId = document.getElementById('staff_id').value;

            if (staffId) {
                // Use AJAX to fetch staff details based on the provided ID
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'fetch_staff_details.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onload = function() {
                    if (xhr.status == 200) {
                        const data = JSON.parse(xhr.responseText);
                        if (data) {
                            document.getElementById('name').value = data.name;
                            document.getElementById('email').value = data.email;
                            document.getElementById('phone').value = data.phone;
                            document.getElementById('type').value = data.type;
                        }
                    }
                };
                xhr.send('id=' + staffId);
            }
        }
    </script>
</head>
<body>
<div class="container">

    <button class="btn btn-dashboard" onclick="location.href='adminpanel.html'">ADMIN PANEL</button>

    <h2>Manage Staff</h2>

    <!-- Action Buttons -->
    <button class="btn btn-add" onclick="showSection('addSection')">Add Staff</button>
    <button class="btn btn-add" onclick="showSection('viewSection')">View Staff</button>
    <button class="btn btn-update" onclick="showSection('updateSection')">Update Staff</button>
    <button class="btn btn-delete" onclick="showSection('deleteSection')">Delete Staff</button>

    <!-- Add Section -->
    <div id="addSection" class="section">
        <h3>Add New Staff</h3>
        <form action="staff_management.php" method="POST">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone:</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Type:</label>
                <select name="type">
                    <option value="yoga">Yoga</option>
                    <option value="cardio">Cardio</option>
                    <option value="boxing">Boxing</option>
                </select>
            </div>
            <button type="submit" class="btn btn-add" name="add_staff">Add Staff</button>
        </form>
    </div>

    <!-- View Section -->
    <div id="viewSection" class="section">
        <h3>Staff Members</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Type</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $conn = new mysqli('localhost', 'root', '', 'fitzone fitness');
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql = "SELECT * FROM staff_details";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['type']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No staff members found</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <!-- Update Section -->
    <div id="updateSection" class="section">
        <h3>Update Staff</h3>
        <form action="staff_management.php" method="POST">
            <div class="form-group">
                <label>Staff ID:</label>
                <input type="number" name="id" id="staff_id" required onchange="fetchStaffDetails()">
            </div>
            <div class="form-group">
                <label>New Name:</label>
                <input type="text" name="name" id="name">
            </div>
            <div class="form-group">
                <label>New Email:</label>
                <input type="email" name="email" id="email">
            </div>
            <div class="form-group">
                <label>New Phone:</label>
                <input type="text" name="phone" id="phone">
            </div>
            <div class="form-group">
                <label>New Type:</label>
                <select name="type" id="type">
                    <option value="yoga">Yoga</option>
                    <option value="cardio">Cardio</option>
                    <option value="boxing">Boxing</option>
                </select>
            </div>
            <button type="submit" class="btn btn-update" name="update_staff">Update Staff</button>
        </form>
    </div>

    <!-- Delete Section -->
    <div id="deleteSection" class="section">
        <h3>Delete Staff</h3>
        <form action="staff_management.php" method="POST">
            <div class="form-group">
                <label>Staff ID:</label>
                <input type="number" name="id" required>
            </div>
            <button type="submit" class="btn btn-delete" name="delete_staff">Delete Staff</button>
        </form>
    </div>

</div>

<?php
$conn = new mysqli('localhost', 'root', '', 'fitzone fitness');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['add_staff'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $type = $_POST['type'];
    $sql = "INSERT INTO staff_details (name, email, phone, type) VALUES ('$name', '$email', '$phone', '$type')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Staff member added successfully'); window.location.href='staff_management.php';</script>";
    }
}

if (isset($_POST['update_staff'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $type = $_POST['type'];
    $sql = "UPDATE staff_details SET name='$name', email='$email', phone='$phone', type='$type' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Staff member updated successfully'); window.location.href='staff_management.php';</script>";
    }
}

if (isset($_POST['delete_staff'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM staff_details WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Staff member deleted successfully'); window.location.href='staff_management.php';</script>";
    }
}

$conn->close();
?>
</body>
</html>
