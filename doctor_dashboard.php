<?php
session_start();

if(!isset($_SESSION['doctor_id'])){
header("Location: doctor_login.php");
exit();
}

include 'db.php';

$login_id = $_SESSION['doctor_id'];

/* Map login ID to database doctor_id */

$doctor_map = [
"DR101"=>1,
"DR102"=>2,
"DR103"=>3,
"DR104"=>4,
"DR105"=>5
];

$doctor_id = $doctor_map[$login_id];

$today = date("Y-m-d");

/* Pending */

$pending = mysqli_query($conn,"
SELECT a.*,p.name as patient,d.name as doctor
FROM appointments a
JOIN patient p ON a.patient_id=p.patient_id
JOIN doctors d ON a.doctor_id=d.doctor_id
WHERE a.doctor_id='$doctor_id'
AND a.appointment_date = '$today'
");

/* Upcoming */

$upcoming = mysqli_query($conn,"
SELECT a.*,p.name as patient,d.name as doctor
FROM appointments a
JOIN patient p ON a.patient_id=p.patient_id
JOIN doctors d ON a.doctor_id=d.doctor_id
WHERE a.doctor_id='$doctor_id'
AND a.appointment_date > '$today'
");

/* Completed */

$completed = mysqli_query($conn,"
SELECT a.*,p.name as patient,d.name as doctor
FROM appointments a
JOIN patient p ON a.patient_id=p.patient_id
JOIN doctors d ON a.doctor_id=d.doctor_id
WHERE a.doctor_id='$doctor_id'
AND a.appointment_date < '$today'
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Doctor Dashboard</title>

<style>

body{
font-family:Arial;
background:linear-gradient(120deg,#4facfe,#00f2fe);
padding:40px;
}

h1{
color:white;
margin-bottom:30px;
}

.section{
background:white;
padding:20px;
border-radius:10px;
margin-bottom:25px;
box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

.section h2{
margin-bottom:15px;
color:#2575fc;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:left;
}

th{
background:#2575fc;
color:white;
}

tr:hover{
background:#f2f2f2;
}

/* Perfect alignment for prescription */

.prescription-form{
display:flex;
align-items:center;
gap:10px;
}

button{
padding:6px 12px;
background:#2575fc;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#1a5edb;
}

select{
padding:5px;
border-radius:4px;
border:1px solid #ccc;
}

</style>

</head>

<body>

<h1>Doctor Dashboard</h1>

<!-- Pending -->

<div class="section">

<h2>Pending Appointments (Today)</h2>

<table>

<tr>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Prescription</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($pending)){

echo "<tr>";

echo "<td>".$row['patient']."</td>";
echo "<td>".$row['doctor']."</td>";
echo "<td>".$row['appointment_date']."</td>";

echo "<td>

<form class='prescription-form' action='doctor_send_rx.php' method='POST'>

<input type='hidden' name='patient_id' value='".$row['patient_id']."'>
<input type='hidden' name='doctor_id' value='".$doctor_id."'>

<select name='disease' required>

<option value=''>Select Disease</option>
<option value='Hypertension'>Hypertension</option>
<option value='Migraine'>Migraine</option>
<option value='Knee Pain'>Knee Pain</option>
<option value='Acne'>Acne</option>
<option value='Viral Fever'>Viral Fever</option>

</select>

<button type='submit'>Generate</button>

</form>

</td>";

echo "</tr>";

}
?>

</table>

</div>


<!-- Upcoming -->

<div class="section">

<h2>Upcoming Appointments</h2>

<table>

<tr>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($upcoming)){

echo "<tr>";
echo "<td>".$row['patient']."</td>";
echo "<td>".$row['doctor']."</td>";
echo "<td>".$row['appointment_date']."</td>";
echo "</tr>";

}
?>

</table>

</div>


<!-- Completed -->

<div class="section">

<h2>Completed Appointments</h2>

<table>

<tr>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($completed)){

echo "<tr>";
echo "<td>".$row['patient']."</td>";
echo "<td>".$row['doctor']."</td>";
echo "<td>".$row['appointment_date']."</td>";
echo "</tr>";

}
?>

</table>

</div>

</body>

</html>