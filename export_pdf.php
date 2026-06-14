<?php
session_start();
if (!isset($_SESSION['user'])) {
    exit;
}
require_once 'vendor/autoload.php';
require_once 'includes/config.php';

use Dompdf\Dompdf;

// Ambil data kegiatan
$stmt = $pdo->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
$kegiatan = $stmt->fetchAll();

// HTML untuk PDF
$html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Kegiatan Mahasiswa</h2>
    <p style="text-align:center; font-size:11px;">Tanggal cetak: ' . date('d F Y') . '</p>
    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:35%">Judul</th>
                <th style="width:15%">Tanggal</th>
                <th style="width:20%">Lokasi</th>
                <th style="width:15%">Penyelenggara</th>
                <th style="width:10%">TTD</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
foreach ($kegiatan as $row) {
    $html .= '<tr>
                <td class="text-center">' . $no++ . '</td>
                <td>' . htmlspecialchars($row['judul']) . '</td>
                <td>' . date('d/m/Y', strtotime($row['tanggal'])) . '</td>
                <td>' . htmlspecialchars($row['lokasi']) . '</td>
                <td>' . htmlspecialchars($row['penyelenggara']) . '</td>
                <td class="text-center">' . ($row['ttd_path'] ? 'Ada' : '-') . '</td>
              </tr>';
}

$html .= '</tbody></table></body></html>';

// Render PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('laporan_kegiatan_' . date('Ymd') . '.pdf', ['Attachment' => 1]);
exit;