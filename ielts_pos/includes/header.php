<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>IELTS Academy POS</title>
<link rel="stylesheet" href="../assets/css/style.css">
<script src="../assets/js/script.js"></script>
</head>
<body>
<header>
<h1>IELTS Academy POS</h1>
<nav>
<a href="../dashboard.php">Dashboard</a> | 
<a href="../students/view_student.php">Students</a> | 
<a href="../payments/view_payments.php">Payments</a> | 
<a href="../attendance/view_attendance.php">Attendance</a> | 
<a href="../results/view_results.php">Results</a> | 
<a href="../reports/monthly_income.php">Reports</a> | 
<a href="../index.php?logout=1">Logout</a>
</nav>
<hr>
</header>
