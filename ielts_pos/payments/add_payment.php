<?php
include('../includes/header.php');
include('../includes/db.php');

$students = $conn->query("SELECT * FROM students");

if(isset($_POST['pay'])){
    $student_id=$_POST['student_id'];
    $type=$_POST['payment_type'];
    $amount=$_POST['amount'];
    $bank=$_POST['bank_reference'];
    $date=date("Y-m-d");
    $receipt = "REC-".time();

    $conn->query("INSERT INTO payments(student_id,payment_type,amount,bank_reference,payment_date,receipt_number)
    VALUES('$student_id','$type','$amount','$bank','$date','$receipt')");
    $msg="Payment Added Successfully!";
}
?>
<h2>Add Payment</h2>
<form method="post">
<select name="student_id" required>
<option value="">Select Student</option>
<?php while($s=$students->fetch_assoc()){ ?>
<option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= $s['student_id'] ?>)</option>
<?php } ?>
</select>
<select name="payment_type" required>
<option value="First Payment">First Payment</option>
<option value="Final Payment">Final Payment</option>
</select>
<input type="number" name="amount" placeholder="Amount" required/>
<input type="text" name="bank_reference" placeholder="Bank Reference"/>
<button type="submit" name="pay">Add Payment</button>
</form>
<?php if(isset($msg)) echo "<p>$msg</p>"; ?>
<?php include('../includes/footer.php'); ?>
