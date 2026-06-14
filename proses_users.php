<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once 'includes/config.php';
header('Content-Type: application/json');

// Ambil data user untuk edit (JSON)
if (isset($_GET['get'])) {
    $id = (int)$_GET['get'];
    $stmt = $pdo->prepare("SELECT id, nim, nama, role FROM users WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

// Hapus user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Jangan hapus diri sendiri
    if ($id != $_SESSION['user']['id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        header('Location: users.php?success=User berhasil dihapus');
    } else {
        header('Location: users.php?error=Tidak bisa menghapus akun sendiri');
    }
    exit;
}

// Simpan / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'mahasiswa';

    if (empty($nim) || empty($nama)) {
        header('Location: users.php?error=NIM dan nama wajib diisi');
        exit;
    }

    try {
        if ($id) {
            // Update
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("UPDATE users SET nim=?, nama=?, password=?, role=? WHERE id=?");
                $stmt->execute([$nim, $nama, $hashed, $role, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET nim=?, nama=?, role=? WHERE id=?");
                $stmt->execute([$nim, $nama, $role, $id]);
            }
            header('Location: users.php?success=User berhasil diperbarui');
        } else {
            // Insert baru
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (nim, password, nama, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nim, $hashed, $nama, $role]);
            header('Location: users.php?success=User baru berhasil ditambahkan');
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header('Location: users.php?error=NIM sudah terdaftar');
        } else {
            header('Location: users.php?error=Gagal: ' . $e->getMessage());
        }
    }
    exit;
}