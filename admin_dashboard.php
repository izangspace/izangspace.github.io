<?php
session_start();
include("config/database.php");

// Redirect if admin not logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
            background-image: url("/student_dues_system/images/4.jpg");
            background-size: 1000px;
        }

        .navbar {
            background-color: green;
            color: #fff;
            padding: 15px;
            text-align: center;
        }

        .container {
            max-width: 500px;
            margin: 200px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            text-align: center;
            opacity: 0.9;
            
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        .buttons a {
            text-decoration: none;
            display: block;
            margin: 15px 0;
        }

        .buttons button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: green;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .buttons button:hover {
            background-color: #218838;
        }

        .logout {
            background-color: green;
        }

        .logout:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="navbar">
    Welcome, Admin 
</div>

<div class="container">
    <h2>Admin Dashboard</h2>

    <div class="buttons">
        <a href="view_students.php"><button>View Students</button></a>
        <a href="view_payments.php"><button>View Payments</button></a>
        <a href="verify_payment.php"><button>Verify Payments</button></a>
        <a href="admin_login.php"><button class="logout" onclick="return confirm('Logout?')">Logout</button></a>
    </div>
</div>

</body>
</html>
