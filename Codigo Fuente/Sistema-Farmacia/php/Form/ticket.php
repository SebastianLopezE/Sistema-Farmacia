<?php
require('../../fpdf186/fpdf.php');
require_once '../../Config/conexion.php';
require_once '../../Model/Producto.php';

$foliot_detalle = $_GET['id'];
$objProducto = new Producto();
$resultado_detalle = $objProducto->getDetalleVenta($foliot_detalle);

$pdf = new FPDF('p','mm',array(80,150));
//$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(10,10,'Farmacia FIC');
$pdf->Image('../../img/logo-Fic.png', 50, 11, 20);
$pdf->SetFont('Arial','I',11);
$pdf->Cell(30,20,'Folio:'.$foliot_detalle);
$pdf->Ln(17);

$pdf->SetFont('Arial','I',11);
$pdf->Cell(30,20,'Detalle de Productos');
$pdf->Ln(8);
$pdf->Cell(0,15,utf8_decode("-----------------------------------------------"),0);
$pdf->SetFont('Arial','B', 10);
$pdf->Ln(1);
$pdf->Cell(30, 25,'PRODUCTO  |  CANTIDAD  |  PRECIO');

if ($resultado_detalle) {
    $total = 0;
    while ($detalle = $resultado_detalle->fetchObject()) {
        $pdf->Ln(2);
        $pdf->SetFont('Arial','I', 10);
        $pdf->Cell(30, 35, $detalle->producto);

        $pdf->SetFont('Arial','I', 10);
        $pdf->Cell(18, 35, $detalle->cantidad);

        $pdf->SetFont('Arial','I', 10);
        $pdf->Cell(55, 35, "$".$detalle->precio);

        $pdf->Ln(2);
        $total = $total + round($detalle->cantidad*$detalle->precio,2);
    }

    $pdf->SetFont('Arial','B', 12);
    $pdf->Cell(30, 50,'Total');

    $pdf->SetFont('Arial','I', 12);
    $precioFormateado = number_format($total, 2);
    $pdf->Cell(55, 50,"$ ".$precioFormateado, 0, 1);
}
$pdf->Output();

?>