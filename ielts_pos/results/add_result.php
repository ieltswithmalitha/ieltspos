<?php
include('../includes/header.php');
include('../includes/db.php');

$students = $conn->query("SELECT * FROM students");

if(isset($_POST['add'])){
    $student_id = $_POST['student_id'];
    $module     = $_POST['module'];
    $band       = $_POST['band_score'];
    $date       = $_POST['exam_date'];

    $conn->query("
        INSERT INTO exam_results(student_id, module, band_score, exam_date)
        VALUES('$student_id','$module','$band','$date')
    ");

    $msg = "Result added successfully!";
}
?>

<h2>Add Exam Result</h2>

<form method="post">
<select name="student_id" required>
<option value="">Select Student</option>
<?php while($s = $students->fetch_assoc()) { ?>
<option value="<?= $s['id'] ?>">
<?= $s['name'] ?> (<?= $s['student_id'] ?>)
</option>
<?php } ?>
</select>

<input type="text" name="module" placeholder="Module (Reading/Writing/etc)" required/>
<input type="number" step="0.1" name="band_score" placeholder="Band Score" required/>
<input type="date" name="exam_date" required/>

<button type="submit" name="add">Save Result</button>
</form>

<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<?php include('../includes/footer.php'); ?>
