<?php
require_once "config.php";
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
$totalStudents=$conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'];
$totalFees=$conn->query("SELECT COALESCE(SUM(total_fee),0) c FROM students")->fetch_assoc()['c'];
$paid=$conn->query("SELECT COALESCE(SUM(amount),0) c FROM payments WHERE status='SUCCESS'")->fetch_assoc()['c'];
$pending=max(0,$totalFees-$paid);
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Reports</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="simple-page"><div class="report-card"><h1>FEE REPORT</h1>
<div class="report-item"><span>Total Students</span><b><?php echo $totalStudents; ?></b></div>
<div class="report-item"><span>Total College Fee</span><b>₹ <?php echo number_format($totalFees); ?></b></div>
<div class="report-item"><span>Total Collected</span><b class="success">₹ <?php echo number_format($paid); ?></b></div>
<div class="report-item"><span>Total Pending</span><b class="danger">₹ <?php echo number_format($pending); ?></b></div>
<a class="btn outline" href="admin_dashboard.php">← BACK</a></div></body></html>