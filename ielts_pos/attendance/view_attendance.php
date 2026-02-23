<?php
include('../includes/header.php');
include('../includes/db.php');

$attendance = $conn->query("
    SELECT a.*, s.name, s.student_id
    FROM attendance a
    JOIN students s ON a.student_id = s.id
    ORDER BY a.class_date DESC
");
?>

<h2>Attendance Records</h2>

<a href="mark_attendance.php">➕ Mark Attendance</a>

<table border="1">
<tr>
<th>Date</th>
<th>Student</th>
<th>Status</th>
</tr>

<?php while($a = $attendance->fetch_assoc()) { ?>
<tr>
<td><?= $a['class_date'] ?></td>
<td><?= $a['name'] ?> (<?= $a['student_id'] ?>)</td>
<td><?= $a['status'] ?></td>
</tr>
<?php } ?>

</table>

<?php include('../includes/footer.php'); ?>
