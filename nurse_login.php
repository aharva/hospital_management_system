<?php

$error="";

if(isset($_POST['login'])){

$nurse_id=$_POST['nurse_id'];
$password=$_POST['password'];

/* Nurse Login IDs */

$nurses = [
"NURSE01"=>"nurse123",
"NURSE02"=>"nurse234",
"NURSE03"=>"nurse345"
];

if(isset($nurses[$nurse_id]) && $nurses[$nurse_id]==$password){

header("Location:nurse_dashboard.php");
exit();

}else{

$error="Invalid Nurse ID or Password";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Nurse Login</title>

<style>

body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#43e97b;
font-family:Arial;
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

.error{
color:red;
text-align:center;
}

</style>

</head>

<body>

<div class="box">

<h2>Nurse Login</h2>

<?php if($error!=""){ ?>

<p class="error"><?php echo $error; ?></p>

<?php } ?>

<form method="POST">

<input type="text" name="nurse_id" placeholder="Nurse ID" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>

</html>