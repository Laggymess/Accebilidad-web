<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: login_error.php"); exit();
}

require '../vendor/autoload.php';
require '../vendor/tecnickcom/tcpdf/tcpdf.php';

include_once '../resources/db/ArticuloDB.php';
include_once '../resources/db/ComentarioDB.php';

$articulos = ArticuloDB::getArticulosConComentarios();
$comentarios = ComentarioDB::getTodosLosComentarios();

// Crear PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator('AccesibilidadMX');
$pdf->SetAuthor('Administrador');
$pdf->SetTitle('Reporte de Artículos');
$pdf->SetSubject('Reporte del sistema AccesibilidadMX');

$pdf->SetHeaderData('', 0, 'AccesibilidadMX - Reporte de Artículos', 'Generado el ' . date('d/m/Y H:i'));
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->SetFont('helvetica', '', 11);
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Artículos', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 8, 'Fecha: ' . date('d/m/Y H:i'), 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'Artículos publicados', 0, 1);
$pdf->Ln(2);

$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetFillColor(50, 50, 50);
$pdf->SetTextColor(255);
$pdf->Cell(10,  8, '#',          1, 0, 'C', true);
$pdf->Cell(80,  8, 'Título',     1, 0, 'L', true);
$pdf->Cell(50,  8, 'Categoría',  1, 0, 'L', true);
$pdf->Cell(30,  8, 'Comentarios',1, 1, 'C', true);

$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0);
$fill = false;
foreach ($articulos as $i => $art) {
    $pdf->SetFillColor($fill ? 240 : 255, $fill ? 240 : 255, $fill ? 240 : 255);
    $pdf->Cell(10,  7, $i + 1,                                    1, 0, 'C', $fill);
    $pdf->Cell(80,  7, mb_substr($art['titulo'], 0, 45),          1, 0, 'L', $fill);
    $pdf->Cell(50,  7, $art['categoria'],                         1, 0, 'L', $fill);
    $pdf->Cell(30,  7, $art['total_comentarios'],                 1, 1, 'C', $fill);
    $fill = !$fill;
}

$pdf->Ln(8);

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'Comentarios recientes', 0, 1);
$pdf->Ln(2);

$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetFillColor(50, 50, 50);
$pdf->SetTextColor(255);
$pdf->Cell(50, 8, 'Artículo',  1, 0, 'L', true);
$pdf->Cell(30, 8, 'Usuario',   1, 0, 'L', true);
$pdf->Cell(80, 8, 'Comentario',1, 0, 'L', true);
$pdf->Cell(30, 8, 'Fecha',     1, 1, 'C', true);

$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0);
$fill = false;
foreach (array_slice($comentarios, 0, 20) as $com) {
    $pdf->SetFillColor($fill ? 240 : 255, $fill ? 240 : 255, $fill ? 240 : 255);
    $pdf->Cell(50, 7, mb_substr($com['articulo'], 0, 25),    1, 0, 'L', $fill);
    $pdf->Cell(30, 7, $com['usuario'],                       1, 0, 'L', $fill);
    $pdf->Cell(80, 7, mb_substr($com['comentario'], 0, 40),  1, 0, 'L', $fill);
    $pdf->Cell(30, 7, date('d/m/Y', strtotime($com['creado'])), 1, 1, 'C', $fill);
    $fill = !$fill;
}

$pdf->Output('reporte_accesibilidad.pdf', 'D'); // D = forzar descarga
