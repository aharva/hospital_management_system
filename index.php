<?php
include 'db.php';

$message = "";

if(isset($_POST['book'])){

$patient_name = $_POST['patient_name'];
$patient_email = $_POST['patient_email'];
$doctor_id = intval($_POST['doctor_id']);
$date = mysqli_real_escape_string($conn,$_POST['appointment_date']);

/* STEP 1: INSERT PATIENT */
mysqli_query($conn,"
INSERT INTO patient(name,email)
VALUES('$patient_name','$patient_email')
");

/* STEP 2: GET PATIENT ID */
$patient_id = mysqli_insert_id($conn);

/* DEBUG (optional) */
if($patient_id == 0){
    die("❌ Error: patient_id is 0");
}

/* STEP 3: INSERT APPOINTMENT */
$insert = "INSERT INTO appointments(patient_id,doctor_id,appointment_date,status)
VALUES('$patient_id','$doctor_id','$date','Pending')";

if(mysqli_query($conn,$insert)){
    $message="Appointment Booked Successfully!";
}else{
    $message="Error: " . mysqli_error($conn);
}

}

/* COUNTS */
$patient_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM patient"))['total'];
$doctor_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM doctors"))['total'];
$appointment_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM appointments"))['total'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Hospital Management System</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
display:flex;
background:linear-gradient(120deg,#4facfe,#00f2fe);
min-height:100vh;
}

/* sidebar */

.sidebar{
width:220px;
background:#1e1e2f;
color:white;
padding:20px;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar ul{
list-style:none;
}

.sidebar ul li{
padding:12px;
margin-bottom:10px;
background:#2c2c44;
border-radius:6px;
}

.sidebar ul li:hover{
background:#00bcd4;
}

/* main */

.main{
flex:1;
padding:30px;
}

.header{
font-size:28px;
margin-bottom:25px;
color:white;
}

/* cards */

.cards{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
text-align:center;
box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

.card h3{
margin-bottom:10px;
}

.card p{
font-size:22px;
font-weight:bold;
color:#2575fc;
}

/* ===== NEW BOOK APPOINTMENT DESIGN ===== */

.form-box{
background:white;
padding:35px;
border-radius:15px;
width:500px;
box-shadow:0 15px 30px rgba(0,0,0,0.25);
margin-top:20px;
}

.form-box h2{
text-align:center;
margin-bottom:25px;
color:#2575fc;
font-size:24px;
}

.row{
display:flex;
gap:10px;
}

.row select{
flex:1;
}

.form-box select,
.form-box input{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:1px solid #ccc;
font-size:14px;
}

.form-box select:focus,
.form-box input:focus{
border-color:#2575fc;
outline:none;
box-shadow:0 0 8px rgba(37,117,252,0.4);
}

button{
width:100%;
padding:14px;
background:linear-gradient(90deg,#2575fc,#6a11cb);
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
font-weight:bold;
}

button:hover{
background:linear-gradient(90deg,#1a5edb,#4b0fa3);
}

.success{
color:green;
text-align:center;
margin-bottom:15px;
font-weight:bold;
font-size:15px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>🏥 HMS</h2>

<ul>
<li>Dashboard</li>
<li>Patients</li>
<li>Doctors</li>
<li>Appointments</li>
</ul>

</div>


<div class="main">

<div class="header">Hospital Management Dashboard</div>

<div class="cards">

<div class="card">
<h3>Total Patients</h3>
<p><?php echo $patient_count; ?></p>
</div>

<div class="card">
<h3>Total Doctors</h3>
<p><?php echo $doctor_count; ?></p>
</div>

<div class="card">
<h3>Total Appointments</h3>
<p><?php echo $appointment_count; ?></p>
</div>

</div>

<!-- ===== BOOK APPOINTMENT UPDATED ===== -->

<div class="form-box">

<h2>📅 Book Appointment</h2>

<?php
if($message!=""){
echo "<p class='success'>$message</p>";
}
?>

<form method="POST">

<div class="input-group">
<label>👤 Patient Name</label>
<select name="patient_id" required>
<option value="" disabled selected>-- Select Patient --</option>

<?php
$result = mysqli_query($conn,"SELECT * FROM patient");

while($row = mysqli_fetch_assoc($result)){
    echo "<option value='".$row['patient_id']."'>".$row['patient_id']." - ".$row['name']."</option>";
}
?>

</select>
</div>

<div class="input-group">
<label>🩺 Doctor</label>
<select name="doctor_id" required>
<option value="">-- Select Doctor --</option>

<?php
$result=mysqli_query($conn,"SELECT * FROM doctors");
while($row=mysqli_fetch_assoc($result)){
echo "<option value='".$row['doctor_id']."'>".$row['name']."</option>";
}
?>

</select>
</div>

<div class="input-group">
<label>📆 Appointment Date</label>
<input type="date" name="appointment_date" required>
</div>

<button type="submit" name="book">✔ Book Appointment</button>

</form>

</div>

</div>

</body>
</html>
