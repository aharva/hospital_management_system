<?php
include 'db.php';

$id = $_POST['id'];

mysqli_query($conn,"UPDATE prescriptions 
SET status='Approved'
WHERE prescription_id='$id'");

header("Location:nurse_dashboard.php");
?>