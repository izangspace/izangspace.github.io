<?php
session_start();
include("config/database.php");

// Redirect if not logged in
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch all payments by this student
$sql = "SELECT * FROM payments WHERE student_id='$student_id' ORDER BY payment_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Receipts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #007bff;
            color: #fff;
            padding: 15px;
            text-align: center;
        }

        .container {
            max-width: 800px;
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
            background-color: #007bff;
            color: #fff;
        }

        a.button {
            padding: 6px 10px;
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        a.button:hover {
            background-color: #218838;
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
    My Payment Receipts
</div>

<div class="container">
    <h2>My Payments</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Amount</th>
            <th>Receipt</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>₦<?php echo number_format($row['amount'],2); ?></td>
                    <td>
                        <?php if($row['receipt'] != ""): ?>
                            <a href="<?php echo $row['receipt']; ?>" target="_blank">View</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td><?php echo $row['payment_status']; ?></td>
                    <td><?php echo $row['payment_date']; ?></td>
                    <td>
                        <?php if($row['receipt'] != ""): ?>
                            <a class="button" href="<?php echo $row['receipt']; ?>" download>Download</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No payments found.</td></tr>
        <?php endif; ?>
    </table>

    <a class="back" href="student_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
