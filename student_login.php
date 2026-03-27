<?php
session_start();
include("config/database.php");

$message = "";

if(isset($_POST['login'])){
    $matric = $_POST['matric_number'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE matric_number='$matric'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $student = $result->fetch_assoc();
        if(password_verify($password, $student['password'])){
            // Store student info in session
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['full_name'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Matric Number not registered!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <style>
        body {
            background-image: url("/student_dues_system/images/5.png");
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-size: 1000px;
            background-position: center;
            
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            width: 400px;
            opacity: 0.9;
            padding: 60px;
             
            
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: green;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #218838;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: red;
        }

        a {
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Login</h2>

    <?php if($message != "") { echo "<div class='message'>$message</div>"; } ?>

    <form method="POST">
        <input type="text" name="matric_number" placeholder="Matric Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        Not registered? <a href="register_student.php">Register here</a>
    </p>
</div>

</body>
</html>
