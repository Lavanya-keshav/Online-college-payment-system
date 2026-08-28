<?php
require_once "config.php";
if (!isset($_SESSION['student_id'])) { header("Location: student_login.php"); exit; }
$txn = $_GET['txn'] ?? '';
if (!$txn) {
    $stmt = $conn->prepare("SELECT transaction_id FROM payments WHERE student_id=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $_SESSION['student_id']); $stmt->execute();
    $txn = $stmt->get_result()->fetch_assoc()['transaction_id'] ?? '';
}
$stmt = $conn->prepare("SELECT p.*, s.name, s.course, s.year FROM payments p JOIN students s ON s.student_id=p.student_id WHERE p.transaction_id=? AND p.student_id=?");
$stmt->bind_param("ss", $txn, $_SESSION['student_id']); $stmt->execute();
$payment = $stmt->get_result()->fetch_assoc();
if (!$payment) die("Receipt not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Payment Receipt</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="simple-page">
<div class="receipt-print" id="receipt">
<h1>ONLINE COLLEGE FEE PAYMENT</h1>
<p class="receipt-title">PAYMENT RECEIPT</p>
<hr>
<p><b>Transaction ID:</b> <?php echo htmlspecialchars($payment['transaction_id']); ?></p>
<p><b>Student ID:</b> <?php echo htmlspecialchars($payment['student_id']); ?></p>
<p><b>Student Name:</b> <?php echo htmlspecialchars($payment['name']); ?></p>
<p><b>Course:</b> <?php echo htmlspecialchars($payment['course']); ?></p>
<p><b>Year:</b> <?php echo htmlspecialchars($payment['year']); ?></p>
<p><b>Amount Paid:</b> ₹ <?php echo number_format($payment['amount']); ?></p>
<p><b>Payment Method:</b> <?php echo htmlspecialchars($payment['payment_method']); ?></p>
<p><b>Date:</b> <?php echo date("d-m-Y", strtotime($payment['payment_date'])); ?></p>
<p><b>Status:</b> <span class="success"><?php echo htmlspecialchars($payment['status']); ?></span></p>
<hr><p class="center">Thank you for your payment.</p>
</div>
<div class="print-actions">
<button class="btn blue" onclick="window.print()">🖨 PRINT RECEIPT</button>
<a class="btn outline" href="student_dashboard.php">BACK</a>
</div>
</body>
</html>