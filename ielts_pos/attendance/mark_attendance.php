<?php
include('../includes/header.php');
include('../includes/db.php');

$students=$conn->query("SELECT * FROM students");
$date=date("Y-m-d");

if(isset($_POST['mark'])){
    foreach($_POST['status'] as $student_id => $status){
        $conn->query("INSERT INTO attendance(student_id,class_date,status) VALUES('$student_id','$date','$status')");
    }
    $msg="Attendance Marked!";
}
?>
<h2>Mark Attendance (<?= $date ?>)</h2>
<form method="post">
<table border="1">
<tr><th>Name</th><th>Status</th></tr>
<?php while($s=$students->fetch_assoc()){ ?>
<tr>
<td><?= $s['name'] ?></td>
<td>
<select name="status[<?= $s['id'] ?>]">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
</td>
</tr>
<?php } ?>
</table>
<button type="submit" name="mark">Submit</button>
</form>
<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<?php include('../includes/footer.php'); ?>
