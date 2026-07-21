<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fitzone fitness";

if (!isset($_SESSION['user_id'])) {
    header("Location:customerlogin.html");
    exit();
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM register WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: url('../assets/common/profile-3.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.75);
            z-index: 0;
        }

        .dashboard-container {
            display: flex;
            width: 100%;
            max-width: 900px;
            background-color: #222;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.5);
            position: relative;
            z-index: 1;
        }

        .profile-section, .button-section {
            flex: 1;
        }

        .profile-section {
            text-align: center;
            border-right: 1px solid #e74c3c;
            padding-right: 20px;
            margin-right: 20px;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: #333;
            margin: 0 auto 20px;
            overflow: hidden;
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        h2 {
            margin-bottom: 20px;
            color: #e74c3c;
            font-size: 26px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            align-self: flex-start;
            font-weight: bold;
            margin: 10px 0 5px;
            color: #e74c3c;
            font-size: 14px;
        }

        input[type="text"], input[type="number"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            background-color: #333;
            color: #fff;
        }

        input[type="submit"] {
            background-color: #e74c3c;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
            width: 100%;
            max-width: 200px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #c0392b;
        }

        .button-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-left: 20px;
        }

        .button-section button {
            background-color: #e74c3c;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 0;
            width: 100%;
            max-width: 180px;
            transition: background-color 0.3s;
        }

        .button-section button:hover {
            background-color: #c0392b;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
                padding: 20px;
            }

            .profile-section {
                border-right: none;
                border-bottom: 1px solid #e74c3c;
                margin-bottom: 20px;
                padding-right: 0;
                margin-right: 0;
            }

            .button-section {
                padding-left: 0;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="profile-section">
            <div class="profile-image">
                <img src="../assets/common/profile-1.png" alt="Profile Image">
            </div>
            <h2>My Profile</h2>
            <form action="update_profile.php" method="POST">
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>

                <label>Age:</label>
                <input type="number" name="age" value="<?php echo htmlspecialchars($user['age']); ?>" disabled>

                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">

                <label>Phone:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

                <label>Address:</label>
                <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">

                <input type="submit" value="Update Profile">
            </form>
        </div>

        <div class="button-section">
            <button onclick="location.href='view_classes.php'">Available Classes</button>
            <button onclick="location.href='change_classes.php'">Change Classes</button>
            <button onclick="location.href='submit_query.php'">Submit a Query</button>
            <button onclick="location.href='personal_training_form.php'">Personal Training Form</button>
            <button onclick="location.href='customerlogout.php'">Logout</button>
        </div>
    </div>
</body>
</html>
