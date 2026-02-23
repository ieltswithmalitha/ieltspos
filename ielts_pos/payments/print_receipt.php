<?php
include('../includes/db.php');

$receipt_id = $_GET['id'];
$sql = "SELECT p.*, s.name, s.student_id, s.course FROM payments p JOIN students s ON p.student_id = s.id WHERE p.id='$receipt_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<html>
<head>
<style>
.receipt {
    width: 48%;
    float: left;
    margin: 1%;
    border: 1px solid #000;
    padding: 10px;
}
@media print {
    .receipt { page-break-inside: avoid; }
}
</style>
</head>
<body>
<div class="receipt">
    <h3>IELTS Academy</h3>
    <p>Receipt #: <?= $row['receipt_number'] ?></p>
    <p>Student: <?= $row['name'] ?> (<?= $row['student_id'] ?>)</p>
    <p>Course: <?= $row['course'] ?></p>
    <p>Payment Type: <?= $row['payment_type'] ?></p>
    <p>Amount: $<?= $row['amount'] ?></p>
    <p>Bank Ref: <?= $row['bank_reference'] ?></p>
    <p>Date: <?= $row['payment_date'] ?></p>
</div>

<div class="receipt">
    <!-- Duplicate receipt -->
    <h3>IELTS Academy</h3>
    <p>Receipt #: <?= $row['receipt_number'] ?></p>
    <p>Student: <?= $row['name'] ?> (<?= $row['student_id'] ?>)</p>
    <p>Course: <?= $row['course'] ?></p>
    <p>Payment Type: <?= $row['payment_type'] ?></p>
    <p>Amount: $<?= $row['amount'] ?></p>
    <p>Bank Ref: <?= $row['bank_reference'] ?></p>
    <p>Date: <?= $row['payment_date'] ?></p>
</div>

<script>
window.print();
</script>
</body>
</html>
