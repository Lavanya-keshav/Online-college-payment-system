<?php
require_once "config.php";
if (!isset($_SESSION['student_id'])) { header("Location: student_login.php"); exit; }

$studentId = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COALESCE(SUM(amount),0) AS paid FROM payments WHERE student_id=? AND status='SUCCESS'");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$paid = (float)$stmt->get_result()->fetch_assoc()['paid'];
$remaining = max(0, (float)$student['total_fee'] - $paid);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Student Dashboard</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard">
<aside class="sidebar">
  <div class="side-brand">🎓 <span>Student Dashboard</span></div>
  <a class="active" href="student_dashboard.php">⌂ &nbsp; Dashboard</a>
  <a href="pay_fee.php">₹ &nbsp; Pay Fee</a>
  <a href="payment_history.php">☷ &nbsp; Payment History</a>
  <a href="receipt.php">▣ &nbsp; Receipt</a>
  <a href="profile.php">● &nbsp; Profile</a>
  <a href="logout.php">⏻ &nbsp; Logout</a>
</aside>

<main class="main-content">
<header class="dash-header"><b>Welcome, <?php echo htmlspecialchars($student['name']); ?></b><span>👤</span></header>
<div class="content">
  <div class="stat-grid">
    <div class="stat blue-bg"><small>Student ID</small><strong><?php echo htmlspecialchars($student['student_id']); ?></strong></div>
    <div class="stat green-bg"><small>Course</small><strong><?php echo htmlspecialchars($student['course']); ?></strong></div>
    <div class="stat yellow-bg"><small>Year</small><strong><?php echo htmlspecialchars($student['year']); ?></strong></div>
  </div>

  <div class="panel">
    <h3>Fee Details</h3>
    <div class="fee-row"><span>Total Fee</span><b>₹ <?php echo number_format($student['total_fee']); ?></b></div>
    <div class="fee-row"><span>Paid Amount</span><b class="success">₹ <?php echo number_format($paid); ?></b></div>
    <div class="fee-row"><span>Remaining Fee</span><b class="danger">₹ <?php echo number_format($remaining); ?></b></div>
  </div>

  <div class="action-row">
    <a class="btn green" href="pay_fee.php">PAY FEE</a>
    <a class="btn blue" href="payment_history.php">PAYMENT HISTORY</a>
    <a class="btn purple" href="logout.php">LOGOUT</a>
  </div>
</div>
</main>
</div>
</body>
</html>