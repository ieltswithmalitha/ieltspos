<?php
include('../includes/header.php');
include('../includes/db.php');

$month=date("Y-m");
$income=$conn->query("SELECT SUM(amount) as total FROM payments WHERE DATE_FORMAT(payment_date,'%Y-%m')='$month'")->fetch_assoc()['total'];
?>
<h2>Monthly Income Report (<?= $month ?>)</h2>
<p>Total Income: $<?= $income ?></p>
<?php include('../includes/footer.php'); ?>
