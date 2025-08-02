<?php
session_start();
if(!empty($_SESSION['l1'])){
$con= mysqli_connect('localhost','root','','project');


require('fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$width_cell=array(32,40,60,30,50,45);
$pdf->SetFont('Arial','B',16);

$pdf->SetFillColor(193,229,252);
$pdf->Cell($width_cell[0],10,'ID',1,0,'C',true); 
$pdf->Cell($width_cell[0],10,'USERNAME',1,0,'C',true);
$pdf->Cell($width_cell[1],10,'BOOK NAME',1,0,'C',true);
$pdf->Cell($width_cell[4],10,'TOTAL PRICE',1,0,'C',true); 

$pdf->SetFont('Arial','I',14);
$pdf->SetFillColor(235,236,236); 
$u=$_SESSION['l1'];
    $q="select * from user_orders where username like '$u'";
   $r= mysqli_query($con,$q);
    while($row=mysqli_fetch_array($r)){
        $pdf->Ln();
        $pdf->Cell($width_cell[0],10,$row[0],1,0,'C');
        $pdf->Cell($width_cell[0],10,$row[1],1,0,'C');
    $pdf->Cell($width_cell[1],10,$row[2],1,0,'C');
    $pdf->Cell($width_cell[4],10,$row[3],1,0,'C');
    $pdf->Ln();
}

// Cell(float w [, float h [, string txt [, mixed border [, int ln [, string align [, boolean fill [, mixed link]]]]]]])

$pdf->Output();



}
else{
    header("Location: login.php");}
?>
