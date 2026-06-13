<?php
session_start();
if (!isset($_SESSION['user'])) { http_response_code(403); exit; }
require_once 'includes/config.php';

header('Content-Type: application/json');

// Ambil data untuk edit
if (isset($_GET['get'])) {
    $id = (int)$_GET['get'];
    $stmt = $pdo->prepare("SELECT * FROM kegiatan WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($data);
    exit;
}

// Hapus kegiatan
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Hapus file fisik dokumen
    $stmt = $pdo->prepare("SELECT path_file FROM dokumen_kegiatan WHERE kegiatan_id = ?");
    $stmt->execute([$id]);
    while ($file = $stmt->fetch()) {
        if (file_exists($file['path_file'])) unlink($file['path_file']);
    }
    // Hapus file TTD jika ada
    $stmt = $pdo->prepare("SELECT ttd_path FROM kegiatan WHERE id = ?");
    $stmt->execute([$id]);
    $ttd = $stmt->fetchColumn();
    if ($ttd && file_exists($ttd)) unlink($ttd);
    // Hapus dari database
    $pdo->prepare("DELETE FROM kegiatan WHERE id = ?")->execute([$id]);
    header('Location: kegiatan.php?success=Data berhasil dihapus');
    exit;
}

// Simpan atau update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal = $_POST['tanggal'];
    $lokasi = trim($_POST['lokasi']);
    $penyelenggara = trim($_POST['penyelenggara']);
    $ttdBase64 = $_POST['ttd_base64'] ?? '';

    if (empty($judul) || empty($tanggal)) {
        header('Location: kegiatan.php?error=Judul dan tanggal wajib diisi');
        exit;
    }

    try {
        // Proses TTD
        $ttdPath = null;
        if (!empty($ttdBase64) && strpos($ttdBase64, 'data:image/png;base64,') === 0) {
            $base64 = substr($ttdBase64, 22); // Hapus header
            $data = base64_decode($base64);
            $ttdDir = 'uploads/ttd/';
            if (!is_dir($ttdDir)) mkdir($ttdDir, 0777, true);
            $ttdFilename = 'ttd_' . time() . '_' . uniqid() . '.png';
            $ttdPath = $ttdDir . $ttdFilename;
            file_put_contents($ttdPath, $data);
        }

        if ($id) {
            // Update, jika ada TTD baru, hapus yang lama jika ada
            if ($ttdPath) {
                $stmt = $pdo->prepare("SELECT ttd_path FROM kegiatan WHERE id = ?");
                $stmt->execute([$id]);
                $oldPath = $stmt->fetchColumn();
                if ($oldPath && file_exists($oldPath)) unlink($oldPath);
            }
            $stmt = $pdo->prepare("UPDATE kegiatan SET judul=?, deskripsi=?, tanggal=?, lokasi=?, penyelenggara=?, ttd_path=? WHERE id=?");
            $stmt->execute([$judul, $deskripsi, $tanggal, $lokasi, $penyelenggara, $ttdPath, $id]);
            $kegiatan_id = $id;
            $msg = 'diperbarui';
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO kegiatan (judul, deskripsi, tanggal, lokasi, penyelenggara, ttd_path) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$judul, $deskripsi, $tanggal, $lokasi, $penyelenggara, $ttdPath]);
            $kegiatan_id = $pdo->lastInsertId();
            $msg = 'ditambahkan';
        }

        // Upload files dokumen
        if (!empty($_FILES['files']['name'][0])) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $totalFiles = count($_FILES['files']['name']);
            for ($i = 0; $i < $totalFiles; $i++) {
                $namaAsli = $_FILES['files']['name'][$i];
                $tmpName = $_FILES['files']['tmp_name'][$i];
                $ukuran = $_FILES['files']['size'][$i];
                $tipe = $_FILES['files']['type'][$i];
                $ext = pathinfo($namaAsli, PATHINFO_EXTENSION);
                $namaSimpan = time() . '_' . uniqid() . '.' . $ext;
                $pathSimpan = $uploadDir . $namaSimpan;

                if (move_uploaded_file($tmpName, $pathSimpan)) {
                    $stmt = $pdo->prepare("INSERT INTO dokumen_kegiatan (kegiatan_id, nama_file, path_file, tipe_file, ukuran) VALUES (?,?,?,?,?)");
                    $stmt->execute([$kegiatan_id, $namaAsli, $pathSimpan, $tipe, $ukuran]);
                }
            }
        }

        header("Location: kegiatan.php?success=Data berhasil $msg");
    } catch (Exception $e) {
        header('Location: kegiatan.php?error=Gagal: ' . $e->getMessage());
    }
}