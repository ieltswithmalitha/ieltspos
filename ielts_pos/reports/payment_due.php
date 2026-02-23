<?php
include('../includes/header.php');
include('../includes/db.php');

/*
Students who paid ONLY First Payment
but NOT Final Payment
*/

$due = $conn->query("
SELECT s.id, s.name, s.student_id
FROM students s
WHERE s.id IN (
    SELECT student_id FROM payments WHERE payment_type='First Payment'
)
AND s.id NOT IN (
    SELECT student_id FROM payments WHERE payment_type='Final Payment'
)
");
?>

<h2>Students With Pending Final Payment</h2>

<table border="1">
<tr>
<th>Student ID</th>
<th>Name</th>
</tr>

<?php while($d = $due->fetch_assoc()) { ?>
<tr>
<td><?= $d['student_id'] ?></td>
<td><?= $d['name'] ?></td>
</tr>
<?php } ?>

</table>

<?php include('../includes/footer.php'); ?>
