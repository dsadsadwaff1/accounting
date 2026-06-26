<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Hello World!');
$pdf->Output('D', 'test.pdf');
exit;
?>