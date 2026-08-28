<?php
require_once "config.php";
if (!isset($_SESSION['student_id'])) { header("Location: student_login.php"); exit; }
$stmt = $conn->prepare("SELECT * FROM payments WHERE student_id=? ORDER BY payment_date DESC, id DESC");
$stmt->bind_param("s", $_SESSION['student_id']); $stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Payment History</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="simple-page">
<div class="table-card">
<h1>PAYMENT HISTORY</h1>
<div class="table-wrap">
<table>
<thead><tr><th>S.No.</th><th>Transaction ID</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th>Receipt</th></tr></thead>
<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo htmlspecialchars($row['transaction_id']); ?></td>
<td>₹ <?php echo number_format($row['amount']); ?></td>
<td><?php echo htmlspecialchars($row['payment_method']); ?></td>
<td><?php echo date("d-m-Y", strtotime($row['payment_date'])); ?></td>
<td class="success"><?php echo htmlspecialchars($row['status']); ?></td>
<td><a href="receipt.php?txn=<?php echo urlencode($row['transaction_id']); ?>">View</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<a class="btn outline" href="student_dashboard.php">← BACK</a>
</div>
</body>
</html>