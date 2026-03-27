<?php
session_start();
include("config/database.php");

// Redirect if not logged in
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

// Fetch student info
$student_id = $_SESSION['student_id'];
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

// Fetch department dues
$dept_name = $student['department'];
$sql_dept = "SELECT * FROM departments WHERE department_name='$dept_name'";
$result_dept = $conn->query($sql_dept);
$department = $result_dept->fetch_assoc();
$dues_amount = $department ? $department['dues_amount'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            background-image: url("/student_dues_system/images/5.jpg");
            background-size: 100%;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #28a745;
            color: #fff;
            padding: 15px;
            text-align: center;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #fff;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            text-align: center;
            opacity: 0.80;
            box-shadow: 20px 20px 50px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        p {
            font-size: 18px;
            margin: 10px 0;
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
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .buttons button:hover {
            background-color: #218838;
        }

        .logout {
            background-color: #dc3545;
        }

        .logout:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="navbar">
    Welcome, <?php echo $_SESSION['student_name']; ?>
</div>

<div class="container">
    <h2>Dashboard</h2>

    <p><strong>Matric Number:</strong> <?php echo $student['matric_number']; ?></p>
    <p><strong>Department:</strong> <?php echo $student['department']; ?></p>
    <p><strong>Dues Amount:</strong> ₦300<?php echo number_format($dues_amount,2); ?></p>

    <div class="buttons">
        <a href="pay_dues.php"><button>Pay Dues</button></a>
        <a href="student_login.php"><button class="logout" onclick="return confirm('Are you sure you want to logout?')">Logout</button></a>
    </div>
</div>

</body>
</html>