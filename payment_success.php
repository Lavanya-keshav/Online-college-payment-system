<?php
require_once "config.php";
if (!isset($_SESSION['student_id'])) { header("Location: student_login.php"); exit; }
$txn = $_GET['txn'] ?? ($_SESSION['last_transaction'] ?? '');
$stmt = $conn->prepare("SELECT p.*, s.name FROM payments p JOIN students s ON s.student_id=p.student_id WHERE p.transaction_id=? AND p.student_id=?");
$stmt->bind_param("ss", $txn, $_SESSION['student_id']);
$stmt->execute();
$payment = $stmt->get_result()->fetch_assoc();
if (!$payment) die("Transaction not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Payment Successful</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="simple-page">
<div class="success-card">
<div class="success-icon">✓</div>
<h1>PAYMENT SUCCESSFUL!</h1>
<p>Your payment has been completed successfully.</p>
<div class="receipt-box">
<p><b>Transaction ID</b><span><?php echo htmlspecialchars($payment['transaction_id']); ?></span></p>
<p><b>Student ID</b><span><?php echo htmlspecialchars($payment['student_id']); ?></span></p>
<p><b>Amount Paid</b><span class="success">₹ <?php echo number_format($payment['amount']); ?></span></p>
<p><b>Date</b><span><?php echo date("d-m-Y", strtotime($payment['payment_date'])); ?></span></p>
<p><b>Status</b><span class="success"><?php echo htmlspecialchars($payment['status']); ?></span></p>
</div>
<div class="action-row">
<a class="btn blue" href="receipt.php?txn=<?php echo urlencode($payment['transaction_id']); ?>">▣ VIEW RECEIPT</a>
<a class="btn outline" href="student_dashboard.php">BACK TO DASHBOARD</a>
</div>
</div>
</body>
</html>