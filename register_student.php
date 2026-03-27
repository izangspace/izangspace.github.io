<?php
include("config/database.php");

$message = "";

if(isset($_POST['register'])){
    $matric = $_POST['matric_number'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if matric number already exists
    $check = $conn->query("SELECT * FROM students WHERE matric_number='$matric'");
    if($check->num_rows > 0){
        $message = "Matric Number already registered!";
    } else {
        $sql = "INSERT INTO students (matric_number, full_name, email, department, password)
                VALUES ('$matric', '$full_name', '$email', '$department', '$password')";
        if($conn->query($sql)){
            $message = "Registration successful! <a href='student_login.php'>Login here</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
body {
            
        background-image: url("/student_dues_system/images/3.jpg");   
        font-family: Arial, sans-serif;
            display:flex;
            justify-content: center;
            align-items: center;
            height: 200vh;
           background-size: cover;
           
         
        }
        .container {
            background-color: #fff;
            padding: 50px;
            padding-right: 75px;
            border-radius: 10px;
            box-shadow: 20px 20px 50px rgba(0,0,0,0.2);
            width: 500px;
            height: 600px;
            margin-right: 20px;
            margin-left: 20px;
            opacity: 0.95;
        }

        h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: white;
            margin-left: 20px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            height: 30px;
            padding-top: 15px;
            padding-bottom: 15px;
            margin: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 80%;
            height: 40%;
            padding: 12px;
            border: none;
            border-radius: 15px;
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            margin-top: 50px;
            margin-left: 60px;
            margin-right: 30px;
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
    <h2>Student Registration</h2>

    <?php if($message != "") { echo "<div class='message'>$message</div>"; } ?>

    <form method="POST">
        <input type="text" name="matric_number" placeholder="Matric Number" required>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="department" placeholder="Department" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        Already registered? <a href="student_login.php">Login here</a>
    </p>
</div>

</body>
</html>
