<?php
include 'db.php';

if(isset($_POST['login'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);

/* CHECK IF PATIENT ALREADY EXISTS */
$check = mysqli_query($conn,"SELECT * FROM patient WHERE name='$name'");

if(mysqli_num_rows($check)==0){
    mysqli_query($conn,"INSERT INTO patient(name) VALUES('$name')");
}

header("Location:index.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Patient Login</title>

<style>

body{
font-family:Arial;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#4facfe;
}

.box{
background:white;
padding:30px;
border-radius:10px;
width:300px;
}

input{
width:100%;
padding:10px;
margin:10px 0;
}

button{
width:100%;
padding:10px;
background:#2575fc;
color:white;
border:none;
}

</style>

</head>

<body>

<div class="box">

<h2>Patient Login</h2>

<form method="POST">

<input type="text" name="name" placeholder="Enter Patient Name" required>

<button name="login">Login</button>

</form>

</div>

</body>
</html>