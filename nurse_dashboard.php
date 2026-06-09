<?php
session_start();

if(!isset($_SESSION['nurse_id'])){
    header("Location: nurse_login.php");
    exit();
}
include 'db.php';


$prescriptions = mysqli_query($conn,"
SELECT pr.*, p.name as patient
FROM prescriptions pr
JOIN patient p ON pr.patient_id = p.patient_id
WHERE pr.status='Pending'
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Nurse Dashboard</title>

<style>

body{
font-family:Arial;
background:linear-gradient(120deg,#4facfe,#00f2fe);
padding:40px;
}

.section{
background:white;
padding:20px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border:1px solid #ddd;
}

th{
background:#2575fc;
color:white;
}

button{
padding:8px 15px;
background:green;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

</style>

</head>

<body>

<h1 style="color:white;">Nurse Prescription Review</h1>

<div class="section">

<h2>Pending Prescriptions</h2>

<table>

<tr>
<th>Patient</th>
<th>Diagnosis</th>
<th>Medicines</th>
<th>Advice</th>
<th>Next Visit</th>
<th>Action</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($prescriptions)){

echo "<tr>";

echo "<td>".$row['patient']."</td>";
echo "<td>".$row['diagnosis']."</td>";
echo "<td>".$row['medicines']."</td>";
echo "<td>".$row['advice']."</td>";
echo "<td>".$row['next_visit']."</td>";

echo "<td>
<form method='POST' action='approve_prescription.php'>
<input type='hidden' name='id' value='".$row['prescription_id']."'>
<button>Approve</button>
</form>
</td>";

echo "</tr>";

}

?>

</table>

</div>

</body>
</html>