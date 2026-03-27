<?php
session_start();
include("config/database.php");

// Redirect if not logged in
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";

// Fetch student info and dues
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

$dept_name = $student['department'];
$sql_dept = "SELECT * FROM departments WHERE department_name='$dept_name'";
$result_dept = $conn->query($sql_dept);
$department = $result_dept->fetch_assoc();
$dues_amount = $department ? $department['dues_amount'] : 0;

// Handle form submission
if(isset($_POST['pay'])){
    $amount = $dues_amount; // or allow custom
    $receipt_name = $_FILES['receipt']['name'];
    $receipt_tmp = $_FILES['receipt']['tmp_name'];
    $upload_dir = "uploads/receipts/";

    // Ensure uploads folder exists
    if(!is_dir($upload_dir)){
        mkdir($upload_dir, 0777, true);
    }

    $target_file = $upload_dir . time() . "_" . basename($receipt_name);

    if(move_uploaded_file($receipt_tmp, $target_file)){
        $sql_insert = "INSERT INTO payments (student_id, amount, receipt, payment_status)
                       VALUES ('$student_id', '$amount', '$target_file', 'Pending')";
        if($conn->query($sql_insert)){
            $message = "Payment submitted successfully! Await admin verification.";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Failed to upload receipt.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay Dues</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="file"] {
            margin: 15px 0;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #218838;
        }

        .message {
            margin-bottom: 15px;
            color: green;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Pay Dues</h2>

    <?php if($message != "") { echo "<div class='message'>$message</div>"; } ?>

    <p><strong>Student:</strong> <?php echo $student['full_name']; ?></p>
    <p><strong>Department:</strong> <?php echo $student['department']; ?></p>
    <p><strong>Amount for returning students:</strong> ₦300<?php echo number_format($dues_amount,2); ?></p>
    <p><strong>Amount for fresh students:</strong> ₦800<?php echo number_format($dues_amount,2); ?></p>
    <p><strong>make a transfer to the account below:</p>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="receipt" accept="image/*" required>
        <button type="submit" name="pay">Submit Payment</button>
    </form>

    <p style="margin-top:15px;"><a href="student_dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
