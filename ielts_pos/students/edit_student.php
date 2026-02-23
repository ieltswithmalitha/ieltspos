<?php
include('../includes/header.php');
include('../includes/db.php');

$id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){
    $name   = $_POST['name'];
    $phone  = $_POST['phone'];
    $email  = $_POST['email'];
    $nic    = $_POST['nic'];
    $course = $_POST['course'];

    $conn->query("UPDATE students 
        SET name='$name', phone='$phone', email='$email', nic_passport='$nic', course='$course'
        WHERE id='$id'");

    $msg = "Student updated successfully!";
}
?>

<h2>Edit Student</h2>

<form method="post">
<input type="text" name="name" value="<?= $student['name'] ?>" required/>
<input type="text" name="phone" value="<?= $student['phone'] ?>"/>
<input type="email" name="email" value="<?= $student['email'] ?>"/>
<input type="text" name="nic" value="<?= $student['nic_passport'] ?>"/>
<input type="text" name="course" value="<?= $student['course'] ?>"/>
<button type="submit" name="update">Update</button>
</form>

<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<?php include('../includes/footer.php'); ?>
