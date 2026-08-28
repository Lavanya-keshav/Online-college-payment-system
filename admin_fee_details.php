<?php
require_once "config.php";
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
$q = $conn->query("SELECT s.student_id,s.name,s.total_fee,COALESCE(SUM(p.amount),0) paid FROM students s LEFT JOIN payments p ON p.student_id=s.student_id AND p.status='SUCCESS' GROUP BY s.student_id ORDER BY s.id");
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Fee Details</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="simple-page"><div class="table-card wide"><h1>FEE DETAILS</h1><div class="table-wrap"><table>
<tr><th>Student ID</th><th>Name</th><th>Total Fee</th><th>Paid</th><th>Remaining</th></tr>
<?php while($r=$q->fetch_assoc()): $remain=max(0,$r['total_fee']-$r['paid']); ?><tr><td><?php echo htmlspecialchars($r['student_id']); ?></td><td><?php echo htmlspecialchars($r['name']); ?></td><td>₹ <?php echo number_format($r['total_fee']); ?></td><td class="success">₹ <?php echo number_format($r['paid']); ?></td><td class="danger">₹ <?php echo number_format($remain); ?></td></tr><?php endwhile; ?>
</table></div><a class="btn outline" href="admin_dashboard.php">← BACK</a></div></body></html>