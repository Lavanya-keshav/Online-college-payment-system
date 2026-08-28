<?php
require_once "config.php";
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
$q=$conn->query("SELECT p.*,s.name FROM payments p JOIN students s ON s.student_id=p.student_id ORDER BY p.id DESC");
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Payments</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="simple-page"><div class="table-card wide"><h1>ALL PAYMENTS</h1><div class="table-wrap"><table>
<tr><th>Transaction ID</th><th>Student ID</th><th>Name</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th></tr>
<?php while($r=$q->fetch_assoc()): ?><tr><td><?php echo htmlspecialchars($r['transaction_id']); ?></td><td><?php echo htmlspecialchars($r['student_id']); ?></td><td><?php echo htmlspecialchars($r['name']); ?></td><td>₹ <?php echo number_format($r['amount']); ?></td><td><?php echo htmlspecialchars($r['payment_method']); ?></td><td><?php echo date("d-m-Y",strtotime($r['payment_date'])); ?></td><td class="success"><?php echo htmlspecialchars($r['status']); ?></td></tr><?php endwhile; ?>
</table></div><a class="btn outline" href="admin_dashboard.php">← BACK</a></div></body></html>