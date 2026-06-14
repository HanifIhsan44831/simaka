<?php
session_start();
if (!isset($_SESSION['user'])) {
    exit;
}
require_once 'includes/config.php';

// Set header untuk download file CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan_kegiatan_' . date('Ymd') . '.csv"');

// Buka output buffer
$output = fopen('php://output', 'w');

// Tulis BOM agar karakter terbaca dengan benar di Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Header kolom
fputcsv($output, ['No', 'Judul', 'Tanggal', 'Lokasi', 'Penyelenggara', 'TTD']);

// Ambil data kegiatan dari database
$stmt = $pdo->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
$no = 1;
while ($row = $stmt->fetch()) {
    fputcsv($output, [
        $no++,
        $row['judul'],
        date('d/m/Y', strtotime($row['tanggal'])),
        $row['lokasi'],
        $row['penyelenggara'],
        $row['ttd_path'] ? 'Ada' : '-'
    ]);
}

fclose($output);
exit;