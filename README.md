# Online College Fee Payment System

## Technology
- HTML5
- CSS3
- PHP 8+
- MySQL / MariaDB
- XAMPP recommended

## Installation
1. Install XAMPP and start Apache + MySQL.
2. Copy this project folder into `C:/xampp/htdocs/`.
3. Open phpMyAdmin.
4. Create/import `database.sql`.
5. If your MySQL root password is not blank, edit `config.php`.
6. Open:
   `http://localhost/online_college_fee_payment_system/`

## Demo login
Student:
- Username: `lavanya`
- Password: `12345`

Admin:
- Username: `admin`
- Password: `admin123`

## Important
This project records a successful payment in MySQL as a college-project/demo payment flow. It does NOT connect to a real bank, UPI or card gateway. For a real deployment, use a certified payment gateway and never store card credentials.

## Main pages
- `index.php` - Home
- `student_login.php` - Student Login
- `student_dashboard.php` - Student Dashboard
- `pay_fee.php` - Payment page
- `payment_success.php` - Success page
- `payment_history.php` - History
- `receipt.php` - Receipt
- `profile.php` - Student profile
- `admin_login.php` - Admin Login
- `admin_dashboard.php` - Admin Dashboard
- `admin_students.php` - Students
- `admin_fee_details.php` - Fee details
- `admin_payments.php` - All payments
- `admin_reports.php` - Reports
