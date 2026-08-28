<?php
require_once "config.php";
if (!isset($_SESSION['student_id'])) { header("Location: student_login.php"); exit; }
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("s", $_SESSION['student_id']); $stmt->execute();
$s = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Profile</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="simple-page"><div class="form-card">
<h1>STUDENT PROFILE</h1>
<div class="details">
<p><b>Student ID</b><span><?php echo htmlspecialchars($s['student_id']); ?></span></p>
<p><b>Name</b><span><?php echo htmlspecialchars($s['name']); ?></span></p>
<p><b>Username</b><span><?php echo htmlspecialchars($s['username']); ?></span></p>
<p><b>Course</b><span><?php echo htmlspecialchars($s['course']); ?></span></p>
<p><b>Year</b><span><?php echo htmlspecialchars($s['year']); ?></span></p>
<p><b>Email</b><span><?php echo htmlspecialchars($s['email']); ?></span></p>
<p><b>Phone</b><span><?php echo htmlspecialchars($s['phone']); ?></span></p>
</div><a class="back-link" href="student_dashboard.php">← Back to Dashboard</a>
</div></body></html>