<?php
session_start();
if (!isset($_SESSION['user'])) { http_response_code(403); exit; }
require_once 'includes/config.php';

// Hapus media
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Dapatkan path file
    $stmt = $pdo->prepare("SELECT path_file FROM media WHERE id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetchColumn();
    if ($file && file_exists($file)) unlink($file);
    $pdo->prepare("DELETE FROM media WHERE id = ?")->execute([$id]);
    header('Location: media.php?success=Media berhasil dihapus');
    exit;
}

// Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $tipe = $_POST['tipe'] ?? 'video';
    $file = $_FILES['file'] ?? null;

    if (empty($judul) || !$file || $file['error'] !== UPLOAD_ERR_OK) {
        header('Location: media.php?error=Data tidak lengkap');
        exit;
    }

    // Validasi tipe
    $allowedTypes = ['video' => ['video/mp4','video/webm','video/ogg'],
                     'audio' => ['audio/mpeg','audio/ogg','audio/wav'],
                     'animasi' => ['image/gif','image/apng','image/png']]; // tambahkan gif, apng
    if (!in_array($file['type'], $allowedTypes[$tipe])) {
        header('Location: media.php?error=Tipe file tidak didukung untuk ' . $tipe);
        exit;
    }

    // Simpan file
    $uploadDir = 'uploads/media/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $ext;
    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $stmt = $pdo->prepare("INSERT INTO media (judul, tipe, path_file) VALUES (?, ?, ?)");
        $stmt->execute([$judul, $tipe, $destination]);
        header('Location: media.php?success=Media berhasil diupload');
    } else {
        header('Location: media.php?error=Gagal upload file');
    }
}