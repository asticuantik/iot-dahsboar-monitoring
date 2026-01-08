<?php
require_once __DIR__ . '/fpdf/fpdf.php';
include 'koneksi.php';

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// ================= JUDUL =================
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Laporan Data Sensor IoT',0,1,'C');
$pdf->Ln(5);

// ================= HEADER TABEL =================
$pdf->SetFont('Arial','B',10);
$pdf->Cell(45,8,'Timestamp',1);
$pdf->Cell(30,8,'Motion',1);
$pdf->Cell(40,8,'Soil Value',1);
$pdf->Cell(75,8,'Details',1);
$pdf->Ln();

// ================= ISI DATA =================
$pdf->SetFont('Arial','',9);

// batas kering (SAMA DENGAN JS)
$BATAS_KERING = 500;

// ambil data terbaru (samakan dengan dashboard)
$query = mysqli_query($conn, "
    SELECT pesan, kelembapan, timestamp 
    FROM sensor_fix
    ORDER BY id DESC
    LIMIT 20
");

while ($row = mysqli_fetch_assoc($query)) {

    $motion = ($row['pesan'] == 1) ? 'MOTION' : 'No';
    $soil   = intval($row['kelembapan']);
    $isDry  = $soil > $BATAS_KERING;

    // detail (hasil logika)
    $details = '';
    if ($row['pesan'] == 1) {
        $details .= 'INTRUDER ';
    }
    if ($isDry) {
        $details .= 'PUMP ON';
    } else {
        $details .= 'OK';
    }

    $pdf->Cell(45,8,$row['timestamp'],1);
    $pdf->Cell(30,8,$motion,1);
    $pdf->Cell(40,8,$soil . ($isDry ? ' (Kering)' : ' (Basah)'),1);
    $pdf->Cell(75,8,$details,1);
    $pdf->Ln();
}

// ================= OUTPUT =================
$pdf->Output('D', 'laporan_sensor.pdf');
