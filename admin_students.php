<?php
require_once "config.php";
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Students</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="simple-page"><div class="table-card wide"><h1>STUDENTS</h1><div class="table-wrap"><table>
<tr><th>ID</th><th>Name</th><th>Username</th><th>Course</th><th>Year</th><th>Total Fee</th></tr>
<?php while($s=$students->fetch_assoc()): ?><tr><td><?php echo htmlspecialchars($s['student_id']); ?></td><td><?php echo htmlspecialchars($s['name']); ?></td><td><?php echo htmlspecialchars($s['username']); ?></td><td><?php echo htmlspecialchars($s['course']); ?></td><td><?php echo htmlspecialchars($s['year']); ?></td><td>₹ <?php echo number_format($s['total_fee']); ?></td></tr><?php endwhile; ?>
</table></div><a class="btn outline" href="admin_dashboard.php">← BACK</a></div></body></html>