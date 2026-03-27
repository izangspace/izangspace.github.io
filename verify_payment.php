<?php
session_start();
include("config/database.php");

// Redirect if admin not logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// Handle verification action
if(isset($_GET['action']) && isset($_GET['id'])){
    $payment_id = $_GET['id'];
    $action = $_GET['action'];

    if($action == 'approve'){
        $conn->query("UPDATE payments SET payment_status='Approved' WHERE id='$payment_id'");
    } elseif($action == 'reject'){
        $conn->query("UPDATE payments SET payment_status='Rejected' WHERE id='$payment_id'");
    }

    header("Location: verify_payment.php");
    exit();
}

// Fetch pending payments
$sql = "SELECT payments.*, students.full_name, students.matric_number 
        FROM payments 
        JOIN students ON payments.student_id = students.id
        WHERE payments.payment_status='Pending'
        ORDER BY payment_date ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Payments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: green;
            color: #000;
            padding: 15px;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: green;
            color: #000;
        }

        a.button {
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            margin: 2px;
            display: inline-block;
        }

        a.approve {
            background-color: #28a745;
        }

        a.reject {
            background-color: #dc3545;
        }

        a.approve:hover {
            background-color: #218838;
        }

        a.reject:hover {
            background-color: #c82333;
        }

        .back {
            
            margin-top: 15px;
            display: block;
            text-align: center;
        }

        img {
            max-width: 100px;
            max-height: 100px;
        }
    </style>
</head>
<body>

<div class="navbar">
    Admin Panel - Verify Payments
</div>

<div class="container">
    <h2>Pending Payments</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Matric Number</th>
            <th>Amount</th>
            <th>Receipt</th>
            <th>Actions</th>
        </tr>

        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['matric_number']; ?></td>
                    <td>₦<?php echo number_format($row['amount'],2); ?></td>
                    <td>
                        <?php if($row['receipt'] != ""): ?>
                            <a href="<?php echo $row['receipt']; ?>" target="_blank">View</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="button approve" href="?action=approve&id=<?php echo $row['id']; ?>">Approve</a>
                        <a class="button reject" href="?action=reject&id=<?php echo $row['id']; ?>">Reject</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No pending payments.</td></tr>
        <?php endif; ?>
    </table>

    <a class="back" href="admin_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
