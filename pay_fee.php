<?php
require_once "config.php";
if (!isset($_SESSION['student_id'])) { header("Location: student_login.php"); exit; }

$studentId = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("s", $studentId); $stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COALESCE(SUM(amount),0) AS paid FROM payments WHERE student_id=? AND status='SUCCESS'");
$stmt->bind_param("s", $studentId); $stmt->execute();
$paid = (float)$stmt->get_result()->fetch_assoc()['paid'];
$remaining = max(0, (float)$student['total_fee'] - $paid);
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $amount = (float)($_POST['amount'] ?? 0);
    $method = trim($_POST['payment_method'] ?? "");

    if ($amount <= 0) $error = "Enter a valid amount.";
    elseif ($amount > $remaining) $error = "Amount cannot be greater than remaining fee.";
    elseif (!in_array($method, ['UPI','Debit Card','Net Banking'], true)) $error = "Select a valid payment method.";
    else {
        $txn = "TXN" . date("YmdHis") . random_int(100,999);
        $date = date("Y-m-d");
        $stmt = $conn->prepare("INSERT INTO payments(transaction_id,student_id,amount,payment_method,payment_date,status) VALUES(?,?,?,?,?,'SUCCESS')");
        $stmt->bind_param("ssdss", $txn, $studentId, $amount, $method, $date);
        if ($stmt->execute()) {
            $_SESSION['last_transaction'] = $txn;
            header("Location: payment_success.php?txn=" . urlencode($txn));
            exit;
        }
        $error = "Payment could not be recorded.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Pay College Fee</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="simple-page">
<div class="form-card wide">
<h1>PAY COLLEGE FEE</h1>
<?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<div class="details">
<p><b>Student ID</b><span><?php echo htmlspecialchars($student['student_id']); ?></span></p>
<p><b>Student Name</b><span><?php echo htmlspecialchars($student['name']); ?></span></p>
<p><b>Remaining Fee</b><span class="danger">₹ <?php echo number_format($remaining); ?></span></p>
</div>
<form method="post">
<label>Amount</label>
<input type="number" name="amount" min="1" max="<?php echo $remaining; ?>" step="0.01" value="<?php echo $remaining > 0 ? $remaining : 0; ?>" required>
<label>Select Payment Method</label>
<div class="methods">
<label><input type="radio" name="payment_method" value="UPI" checked> 📱 UPI</label>
<label><input type="radio" name="payment_method" value="Debit Card"> 💳 Debit Card</label>
<label><input type="radio" name="payment_method" value="Net Banking"> 🏦 Net Banking</label>
</div>
<button class="btn green full" type="submit">🔒 MAKE PAYMENT</button>
</form>
<a class="back-link" href="student_dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>