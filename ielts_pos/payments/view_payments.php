<?php
include('../includes/header.php');
include('../includes/db.php');

$payments = $conn->query("
    SELECT p.*, s.name, s.student_id 
    FROM payments p
    JOIN students s ON p.student_id = s.id
    ORDER BY p.id DESC
");
?>

<h2>All Payments</h2>

<a href="add_payment.php">➕ Add Payment</a>

<table border="1">
<tr>
<th>Receipt</th>
<th>Student</th>
<th>Type</th>
<th>Amount</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($p = $payments->fetch_assoc()) { ?>
<tr>
<td><?= $p['receipt_number'] ?></td>
<td><?= $p['name'] ?> (<?= $p['student_id'] ?>)</td>
<td><?= $p['payment_type'] ?></td>
<td>$<?= $p['amount'] ?></td>
<td><?= $p['payment_date'] ?></td>
<td>
<a href="print_receipt.php?id=<?= $p['id'] ?>" target="_blank">Print</a>
</td>
</tr>
<?php } ?>

</table>

<?php include('../includes/footer.php'); ?>
