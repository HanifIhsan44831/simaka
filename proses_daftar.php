<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header('Location: dashboard.php');
    exit;
}
require_once 'includes/config.php';
$user_id = $_SESSION['user']['id'];

if (isset($_GET['daftar'])) {
    $kegiatan_id = (int)$_GET['daftar'];

    // Cek apakah sudah terdaftar
    $cek = $pdo->prepare("SELECT id FROM pendaftaran WHERE user_id = ? AND kegiatan_id = ?");
    $cek->execute([$user_id, $kegiatan_id]);
    if ($cek->fetch()) {
        header('Location: daftar_kegiatan.php?error=Anda sudah terdaftar di kegiatan ini.');
        exit;
    }

    // Masukkan pendaftaran
    $stmt = $pdo->prepare("INSERT INTO pendaftaran (user_id, kegiatan_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $kegiatan_id]);
    header('Location: daftar_kegiatan.php?success=Pendaftaran berhasil!');
    exit;
}
?>