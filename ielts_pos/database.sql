CREATE DATABASE IF NOT EXISTS ielts_academy_pos;
USE ielts_academy_pos;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin'
);
INSERT INTO admin_users (username, password, role)
VALUES ('admin', MD5('admin123'), 'admin');

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    nic_passport VARCHAR(50),
    course VARCHAR(100),
    join_date DATE,
    status VARCHAR(20) DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    payment_type ENUM('First Payment','Final Payment') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    bank_reference VARCHAR(100),
    payment_date DATE NOT NULL,
    receipt_number VARCHAR(20) UNIQUE,
    FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_date DATE NOT NULL,
    status ENUM('Present','Absent') DEFAULT 'Absent',
    FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE IF NOT EXISTS exam_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    module VARCHAR(50),
    band_score DECIMAL(3,1),
    exam_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(id)
);
