<?php
include('includes/header.php');
include('includes/db.php');

// Total students
$studentCount = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];

// Payments today
$today = date("Y-m-d");
$todayIncome = $conn->query("SELECT SUM(amount) as total FROM payments WHERE payment_date='$today'")->fetch_assoc()['total'];

// Monthly income
$month = date("Y-m");
$monthIncome = $conn->query("SELECT SUM(amount) as total FROM payments WHERE DATE_FORMAT(payment_date,'%Y-%m')='$month'")->fetch_assoc()['total'];
?>
<h2>Dashboard</h2>
<p>Total Students: <?= $studentCount ?></p>
<p>Today's Income: $<?= $todayIncome ?></p>
<p>This Month Income: $<?= $monthIncome ?></p>
<?php include('includes/footer.php'); ?>
