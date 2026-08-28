<?php
require_once "config.php";
if (isset($_SESSION['admin'])) { header("Location: admin_dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && $password === $admin['password']) {
        $_SESSION['admin'] = $admin['username'];
        header("Location: admin_dashboard.php");
        exit;
    }
    $error = "Invalid admin username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
<div class="login-card">
  <div class="cap-icon">🛡</div>
  <h1>ADMIN LOGIN</h1>
  <?php if ($error): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post">
    <label>Username</label><input name="username" required placeholder="Enter Username">
    <label>Password</label><input type="password" name="password" required placeholder="Enter Password">
    <button class="btn blue full" type="submit">🔒 LOGIN</button>
  </form>
  <p class="login-help">Demo: <b>admin</b> / <b>admin123</b></p>
  <a class="back-link" href="index.php">← Back to Home</a>
</div>
</body>
</html>