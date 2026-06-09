<?php
include 'db.php';
require('fpdf.php');

$id=$_GET['id'];

$data=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT pr.*,p.name as patient
FROM prescriptions pr
JOIN patient p ON pr.patient_id=p.patient_id
WHERE pr.prescription_id='$id'
"));

class PDF extends FPDF{

function Header(){

$this->Image('assets/prescription_bg.jpg',0,0,210);

$this->SetFont('Arial','B',18);
$this->SetTextColor(0,102,204);

$this->Cell(0,15,'CITY CARE HOSPITAL',0,1,'C');

$this->SetFont('Arial','',10);
$this->SetTextColor(50,50,50);

$this->Cell(0,5,'Mumbai | Contact: +91 9876543210',0,1,'C');

$this->Ln(10);

}

function Footer(){

$this->SetY(-15);
$this->SetFont('Arial','I',8);

$this->Cell(0,10,'Get well soon!',0,0,'C');

}

}

$pdf = new PDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',14);
$pdf->SetTextColor(0,0,0);

$pdf->Cell(0,10,'Patient Prescription',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Ln(5);

$pdf->Cell(50,10,'Patient Name:',0);
$pdf->Cell(0,10,$data['patient'],0,1);

$pdf->Cell(50,10,'Diagnosis:',0);
$pdf->Cell(0,10,$data['diagnosis'],0,1);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Medicines',0,1);

$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,8,$data['medicines']);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Advice',0,1);

$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,8,$data['advice']);

$pdf->Ln(5);

$pdf->Cell(50,10,'Next Visit:',0);
$pdf->Cell(0,10,$data['next_visit'],0,1);

$pdf->Ln(15);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Doctor Signature',0,1,'R');

$pdf->Output();
?>