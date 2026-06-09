<?php

session_start();   // START SESSION

$error="";

if(isset($_POST['login'])){

$doctor_id=$_POST['doctor_id'];
$password=$_POST['password'];

/* Dummy doctor login data */

$doctors = [
"DR101"=>"cardio123",
"DR102"=>"neuro123",
"DR103"=>"ortho123",
"DR104"=>"derma123",
"DR105"=>"ped123"
];

if(isset($doctors[$doctor_id]) && $doctors[$doctor_id]==$password){

$_SESSION['doctor_id']=$doctor_id;   // STORE DOCTOR ID IN SESSION

header("Location:doctor_dashboard.php");
exit();

}else{

$error="Invalid Doctor ID or Password";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Doctor Login</title>

<style>

body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#00c6ff;
font-family:Arial;
}

.box{
background:white;
padding:30px;
border-radius:10px;
width:300px;
box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

h2{
text-align:center;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
width:100%;
padding:10px;
background:#2575fc;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#1a5edb;
}

.error{
color:red;
text-align:center;
}

</style>

</head>

<body>

<div class="box">

<h2>Doctor Login</h2>

<?php if($error!=""){ ?>

<p class="error"><?php echo $error; ?></p>

<?php } ?>

<form method="POST">

<input type="text" name="doctor_id" placeholder="Doctor ID" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>

</html>