<?php
include 'db.php';

$patient_id = $_POST['patient_id'];
$doctor_id = $_POST['doctor_id'];
$disease = $_POST['disease'];

/* Default prescriptions */

if($disease=="Hypertension"){
$medicine="Amlodipine 5mg - once daily";
$advice="Reduce salt intake and walk daily";
$next="2 weeks";
}

elseif($disease=="Migraine"){
$medicine="Sumatriptan 50mg";
$advice="Avoid bright lights and stress";
$next="10 days";
}

elseif($disease=="Knee Pain"){
$medicine="Aceclofenac 100mg";
$advice="Avoid heavy lifting";
$next="15 days";
}

elseif($disease=="Acne"){
$medicine="Doxycycline 100mg";
$advice="Avoid oily food";
$next="3 weeks";
}

elseif($disease=="Viral Fever"){
$medicine="Paracetamol 500mg";
$advice="Drink fluids and take rest";
$next="5 days";
}

/* Save prescription */

mysqli_query($conn,"
INSERT INTO prescriptions(patient_id,doctor_id,diagnosis,medicines,advice,next_visit,status)
VALUES('$patient_id','$doctor_id','$disease','$medicine','$advice','$next','Pending')
");

/* redirect back */

header("Location: doctor_dashboard.php");
exit();

?>