<?php
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online College Fee Payment System</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="topbar">
  <div class="brand">Online College Fee Payment System</div>
  <div class="navlinks">
    <a href="index.php">Home</a>
    <a href="#about">About Us</a>
    <a href="#contact">Contact</a>
  </div>
</nav>

<section class="hero">
  <div class="hero-overlay">
    <h1>ONLINE COLLEGE<br>FEE PAYMENT SYSTEM</h1>
    <p>Welcome to Our College</p>
    <span>Pay your fees easily, securely, and anytime.</span>
    <div class="hero-buttons">
      <a class="btn blue" href="student_login.php">👤 Student Login</a>
      <a class="btn green" href="admin_login.php">🛡 Admin Login</a>
    </div>
  </div>
</section>

<section class="features">
  <div><b>🛡</b><strong>Secure Payment</strong><small>100% Safe & Secure</small></div>
  <div><b>🎓</b><strong>Fast & Easy</strong><small>Pay in Just a Few Clicks</small></div>
  <div><b>🎧</b><strong>24/7 Support</strong><small>We are Here to Help</small></div>
</section>

<section id="about" class="info-section">
  <h2>About Us</h2>
  <p>This portal allows students to view fee details, make online fee payments and download payment receipts.</p>
</section>

<section id="contact" class="info-section">
  <h2>Contact</h2>
  <p>College Fee Office | support@example.com | +91 98765 43210</p>
</section>

<footer>© <?php echo date("Y"); ?> Online College Fee Payment System. All Rights Reserved.</footer>
</body>
</html>