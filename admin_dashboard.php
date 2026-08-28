<?php
require_once "config.php";
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }

$totalStudents = (int)$conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'];
$totalCollected = (float)$conn->query("SELECT COALESCE(SUM(amount),0) c FROM payments WHERE status='SUCCESS'")->fetch_assoc()['c'];
$totalFees = (float)$conn->query("SELECT COALESCE(SUM(total_fee),0) c FROM students")->fetch_assoc()['c'];
$pending = max(0, $totalFees - $totalCollected);

$recent = $conn->query("SELECT p.*,s.name FROM payments p JOIN students s ON s.student_id=p.student_id ORDER BY p.id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<div class="dashboard">
<aside class="sidebar admin-side">
<div class="side-brand">🛡 <span>Admin Dashboard</span></div>
<a class="active" href="admin_dashboard.php">⌂ &nbsp; Dashboard</a>
<a href="admin_students.php">♟ &nbsp; Students</a>
<a href="admin_fee_details.php">▤ &nbsp; Fee Details</a>
<a href="admin_payments.php">▣ &nbsp; Payments</a>
<a href="admin_reports.php">▥ &nbsp; Reports</a>
<a href="logout.php">⏻ &nbsp; Logout</a>
</aside>
<main class="main-content">
<header class="dash-header"><b>Admin Dashboard</b><span>Admin 👤</span></header>
<div class="content">
<div class="stat-grid admin-stats">
<div class="stat"><small>Total Students</small><strong><?php echo $totalStudents; ?></strong></div>
<div class="stat"><small>Total Fee Collected</small><strong class="success">₹ <?php echo number_format($totalCollected); ?></strong></div>
<div class="stat"><small>Pending Fees</small><strong class="danger">₹ <?php echo number_format($pending); ?></strong></div>
</div>
<div class="panel">
<h3>Recent Payments</h3>
<div class="table-wrap"><table>
<thead><tr><th>Student ID</th><th>Student Name</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
<tbody>
<?php while($r=$recent->fetch_assoc()): ?>
<tr><td><?php echo htmlspecialchars($r['student_id']); ?></td><td><?php echo htmlspecialchars($r['name']); ?></td>
<td>₹ <?php echo number_format($r['amount']); ?></td><td><?php echo date("d-m-Y",strtotime($r['payment_date'])); ?></td><td class="success"><?php echo htmlspecialchars($r['status']); ?></td></tr>
<?php endwhile; ?>
</tbody></table></div>
</div>
</div>
</main></div></body></html>