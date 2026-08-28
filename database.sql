CREATE DATABASE IF NOT EXISTS college_fee_db;
USE college_fee_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(30) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year VARCHAR(50) NOT NULL,
    email VARCHAR(120) DEFAULT '',
    phone VARCHAR(20) DEFAULT '',
    total_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id VARCHAR(50) UNIQUE NOT NULL,
    student_id VARCHAR(30) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_method VARCHAR(30) NOT NULL,
    payment_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'SUCCESS',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

INSERT INTO students
(student_id,name,username,password,course,year,email,phone,total_fee)
VALUES
('STU001','Lavanya','lavanya','12345','MCA','2nd Year','lavanya@example.com','9876543210',50000),
('STU002','Pooja','pooja','12345','MCA','2nd Year','pooja@example.com','9876543211',45000),
('STU003','Anitha','anitha','12345','MCA','2nd Year','anitha@example.com','9876543212',55000),
('STU004','Keerthi','keerthi','12345','MCA','2nd Year','keerthi@example.com','9876543213',40000),
('STU005','Sindhu','sindhu','12345','MCA','2nd Year','sindhu@example.com','9876543214',48000)
ON DUPLICATE KEY UPDATE student_id=VALUES(student_id);

INSERT INTO admins (username,password)
VALUES ('admin','admin123')
ON DUPLICATE KEY UPDATE username=VALUES(username);

-- Demo payment records. Remove these INSERT statements if you want an empty system.
INSERT INTO payments (transaction_id,student_id,amount,payment_method,payment_date,status)
VALUES
('TXN1001','STU001',15000,'UPI','2026-06-10','SUCCESS'),
('TXN1002','STU001',15000,'Debit Card','2026-07-15','SUCCESS'),
('TXN1003','STU001',20000,'UPI','2026-08-28','SUCCESS')
ON DUPLICATE KEY UPDATE transaction_id=VALUES(transaction_id);
