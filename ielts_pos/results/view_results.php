<?php
include('../includes/header.php');
include('../includes/db.php');

$results = $conn->query("
    SELECT r.*, s.name, s.student_id
    FROM exam_results r
    JOIN students s ON r.student_id = s.id
    ORDER BY r.exam_date DESC
");
?>

<h2>Exam Results</h2>

<a href="add_result.php">➕ Add Result</a>

<table border="1">
<tr>
<th>Date</th>
<th>Student</th>
<th>Module</th>
<th>Band</th>
</tr>

<?php while($r = $results->fetch_assoc()) { ?>
<tr>
<td><?= $r['exam_date'] ?></td>
<td><?= $r['name'] ?> (<?= $r['student_id'] ?>)</td>
<td><?= $r['module'] ?></td>
<td><?= $r['band_score'] ?></td>
</tr>
<?php } ?>

</table>

<?php include('../includes/footer.php'); ?>
