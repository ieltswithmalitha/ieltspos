<?php
include('../includes/header.php');
include('../includes/db.php');
$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<h2>All Students</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Course</th><th>Phone</th><th>Email</th><th>Actions</th></tr>
<?php while($s=$students->fetch_assoc()){ ?>
<tr>
<td><?= $s['student_id'] ?></td>
<td><?= $s['name'] ?></td>
<td><?= $s['course'] ?></td>
<td><?= $s['phone'] ?></td>
<td><?= $s['email'] ?></td>
<td>
<a href="edit_student.php?id=<?= $s['id'] ?>">Edit</a>
</td>
</tr>
<?php } ?>
</table>
<?php include('../includes/footer.php'); ?>
