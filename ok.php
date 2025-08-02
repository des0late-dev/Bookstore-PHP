<?php
session_start();
if(!empty($_SESSION['asd'])){
$con= mysqli_connect('localhost','root','','project');


require('fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$width_cell=array(32,40,60,30,50,45);
$pdf->SetFont('Arial','B',16);

$pdf->SetFillColor(193,229,252);
$pdf->Cell($width_cell[0],10,'USERNAME',1,0,'C',true); 
$pdf->Cell($width_cell[0],10,'ID',1,0,'C',true);
$pdf->Cell($width_cell[1],10,'NAME',1,0,'C',true);
$pdf->Cell($width_cell[4],10,'PRICE DETAILS',1,0,'C',true); 
$pdf->Cell($width_cell[4],10,'TOTAL PRICE',1,1,'C',true); 

$pdf->SetFont('Arial','',14);
$pdf->SetFillColor(235,236,236); 
$total=0;
foreach($_SESSION['asd'] as $key => $value){
    $pdf->Cell($width_cell[0],10,$_SESSION['l1'],1,0,'C');
    $pdf->Cell($width_cell[0],10,$value['id'],1,0,'C');
$pdf->Cell($width_cell[1],10,$value['name'],1,0,'C');
$pdf->Cell($width_cell[4],10,$value['quantity'],1,0,'C');
$total = $total + ($value["quantity"] * $value["price"]);
$pdf->Cell($width_cell[4],10,number_format($value["quantity"] * $value["price"],2),1,0,'C');
$pdf->Ln();

$d1=$value['id'];
    $d2=$_SESSION['l1'];
    $d3=$value['name'];
$q="insert into user_orders values ($d1,'$d2','$d3',$total)";
mysqli_query($con,$q);

}
$pdf->Cell(154,10);
$pdf->Cell($width_cell[4],10,number_format($total,2),1,2,'C');
// Cell(float w [, float h [, string txt [, mixed border [, int ln [, string align [, boolean fill [, mixed link]]]]]]])

$pdf->Output();



}
else{
    echo "<script>alert('Please add any book to the cart first')</script>";
    echo "<script>window.location.href = 'cart.php';</script>";

  
}
?>
