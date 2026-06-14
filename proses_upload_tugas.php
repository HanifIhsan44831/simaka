<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    exit;
}
require_once 'includes/config.php';
$user_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pendaftaran_id = $_POST['pendaftaran_id'] ?? 0;
    $file = $_FILES['file'] ?? null;

    // Validasi pendaftaran milik user ini
    $cek = $pdo->prepare("SELECT id FROM pendaftaran WHERE id = ? AND user_id = ?");
    $cek->execute([$pendaftaran_id, $user_id]);
    if (!$cek->fetch()) {
        header('Location: tugas.php?error=Pendaftaran tidak valid.');
        exit;
    }

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/tugas/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        $destination = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $stmt = $pdo->prepare("INSERT INTO tugas_mahasiswa (pendaftaran_id, nama_file, path_file) VALUES (?, ?, ?)");
            $stmt->execute([$pendaftaran_id, $file['name'], $destination]);
            header('Location: tugas.php?success=File berhasil diupload.');
        } else {
            header('Location: tugas.php?error=Gagal upload file.');
        }
    } else {
        header('Location: tugas.php?error=File tidak valid.');
    }
}
?>