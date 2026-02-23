<?php
include('../includes/header.php');
include('../includes/db.php');

if(isset($_POST['add'])){
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $email=$_POST['email'];
    $nic=$_POST['nic'];
    $course=$_POST['course'];
    $join=date("Y-m-d");
    // Auto student id
    $last_id = $conn->query("SELECT id FROM students ORDER BY id DESC LIMIT 1")->fetch_assoc()['id'];
    $student_id = "STU-".str_pad($last_id+1,4,'0',STR_PAD_LEFT);

    $conn->query("INSERT INTO students(student_id,name,phone,email,nic_passport,course,join_date) VALUES('$student_id','$name','$phone','$email','$nic','$course','$join')");
    $msg="Student Added Successfully!";
}
?>
<h2>Add Student</h2>
<form method="post">
<input type="text" name="name" placeholder="Full Name" required/>
<input type="text" name="phone" placeholder="Phone"/>
<input type="email" name="email" placeholder="Email"/>
<input type="text" name="nic" placeholder="NIC/Passport"/>
<input type="text" name="course" placeholder="Course"/>
<button type="submit" name="add">Add Student</button>
</form>
<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<?php include('../includes/footer.php'); ?>
