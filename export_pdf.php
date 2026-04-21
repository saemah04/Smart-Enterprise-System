<?php
require('fpdf/fpdf.php');
include("config.php");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Task Report',0,1,'C');

$pdf->SetFont('Arial','',12);

$res = mysqli_query($conn,"SELECT task_title,status FROM tasks");

while($row=mysqli_fetch_assoc($res)){
    $pdf->Cell(100,10,$row['task_title'],1);
    $pdf->Cell(50,10,$row['status'],1);
    $pdf->Ln();
}

$pdf->Output();
?>