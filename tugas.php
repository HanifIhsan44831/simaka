<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header('Location: dashboard.php');
    exit;
}
require_once 'includes/config.php';
$user    = $_SESSION['user'];
$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// Kegiatan yang sudah didaftar
$stmt = $pdo->prepare("
    SELECT k.id, k.judul, p.id AS pendaftaran_id
    FROM pendaftaran p
    JOIN kegiatan k ON p.kegiatan_id = k.id
    WHERE p.user_id = ?
");
$stmt->execute([$user['id']]);
$kegiatan_saya = $stmt->fetchAll();

// File yang sudah diupload
$stmt2 = $pdo->prepare("
    SELECT t.*, p.kegiatan_id, k.judul
    FROM tugas_mahasiswa t
    JOIN pendaftaran p ON t.pendaftaran_id = p.id
    JOIN kegiatan k ON p.kegiatan_id = k.id
    WHERE p.user_id = ?
    ORDER BY t.uploaded_at DESC
");
$stmt2->execute([$user['id']]);
$tugas = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Tugas — SIMAKA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ─── DESIGN TOKENS ─────────────────────────────────────── */
        :root {
            --primary:        #2563eb;
            --primary-hover:  #1d4ed8;
            --primary-light:  #eff6ff;
            --primary-ring:   rgba(37,99,235,.2);

            --background:     #f8fafc;
            --surface:        #ffffff;
            --surface-2:      #f1f5f9;

            --text-primary:   #0f172a;
            --text-secondary: #64748b;
            --text-muted:     #94a3b8;

            --border:         #e2e8f0;
            --border-focus:   #93c5fd;

            --success:        #22c55e;
            --success-light:  #f0fdf4;
            --success-text:   #15803d;
            --danger:         #ef4444;
            --danger-light:   #fef2f2;
            --danger-text:    #b91c1c;
            --cyan:           #06b6d4;
            --cyan-light:     #ecfeff;
            --cyan-text:      #0e7490;

            --shadow-sm:  0 1px 2px rgba(0,0,0,.05);
            --shadow-md:  0 4px 12px rgba(0,0,0,.08);
            --shadow-xl:  0 24px 56px rgba(0,0,0,.14);

            --radius-sm:   8px;
            --radius-md:   12px;
            --radius-lg:   16px;
            --radius-xl:   20px;
            --radius-full: 999px;

            --transition: 0.2s cubic-bezier(0.4,0,0.2,1);
            --sidebar-w:  260px;
        }

        /* ─── RESET ──────────────────────────────────────────────── */
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px; line-height: 1.5;
            background: var(--background); color: var(--text-primary);
            display: flex; height: 100vh; overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }

        /* ─── SIDEBAR ────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w); background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            flex-shrink: 0; z-index: 40;
            transition: transform var(--transition);
        }
        .sidebar-logo {
            display: flex; align-items: center; gap: 12px;
            padding: 20px 20px 18px; border-bottom: 1px solid var(--border);
        }
        .logo-mark {
            width: 38px; height: 38px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
            box-shadow: 0 4px 12px var(--primary-ring);
        }
        .logo-text { font-size: 17px; font-weight: 700; letter-spacing: -.4px; }
        .sidebar-section { padding: 16px 12px 4px; }
        .sidebar-section-label {
            font-size: 10px; font-weight: 600; letter-spacing: .08em;
            text-transform: uppercase; color: var(--text-muted);
            padding: 0 8px; margin-bottom: 4px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: var(--radius-sm);
            color: var(--text-secondary); font-size: 13.5px; font-weight: 500;
            transition: all var(--transition); margin-bottom: 1px;
        }
        .nav-item i { width: 18px; font-size: 14px; text-align: center; flex-shrink: 0; }
        .nav-item:hover { background: var(--surface-2); color: var(--text-primary); }
        .nav-item.active { background: var(--primary-light); color: var(--primary); font-weight: 600; }
        .nav-item.active i { color: var(--primary); }
        .sidebar-footer {
            padding: 16px 20px; border-top: 1px solid var(--border);
            margin-top: auto; display: flex; align-items: center; gap: 8px;
        }
        .status-dot { width: 6px; height: 6px; background: var(--success); border-radius: 50%; box-shadow: 0 0 0 2px rgba(34,197,94,.2); }
        .status-text { font-size: 11px; color: var(--text-muted); }

        /* ─── MAIN ───────────────────────────────────────────────── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }

        /* ─── TOPBAR ─────────────────────────────────────────────── */
        .topbar {
            height: 60px; background: var(--surface); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; flex-shrink: 0; gap: 16px;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .hamburger {
            display: none; background: none; border: none; cursor: pointer;
            padding: 6px; border-radius: var(--radius-sm); color: var(--text-secondary);
            transition: background var(--transition);
        }
        .hamburger:hover { background: var(--surface-2); }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; }
        .breadcrumb-link { color: var(--text-muted); transition: color var(--transition); }
        .breadcrumb-link:hover { color: var(--text-primary); }
        .breadcrumb-sep { color: var(--text-muted); font-size: 10px; }
        .breadcrumb-current { color: var(--text-primary); font-weight: 600; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .user-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 14px 6px 6px; border: 1px solid var(--border);
            border-radius: var(--radius-full); transition: all var(--transition);
        }
        .user-pill:hover { border-color: var(--border-focus); box-shadow: var(--shadow-sm); }
        .user-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; }
        .user-role { font-size: 10px; color: var(--text-muted); }
        .btn-logout {
            display: inline-flex; align-items: center; gap: 7px;
            background: transparent; border: 1px solid var(--border);
            padding: 8px 14px; border-radius: var(--radius-md);
            color: var(--text-secondary); font-size: 13px; font-weight: 500;
            font-family: inherit; cursor: pointer; transition: all var(--transition);
        }
        .btn-logout:hover { background: var(--danger-light); border-color: #fca5a5; color: var(--danger); }

        /* ─── CONTENT ────────────────────────────────────────────── */
        .content { flex: 1; padding: 28px 32px; overflow-y: auto; }
        .animate-in { animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

        /* ─── ALERTS ─────────────────────────────────────────────── */
        .alert {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 13px 16px; border-radius: var(--radius-md);
            margin-bottom: 20px; font-size: 13.5px; font-weight: 500;
            border: 1px solid transparent;
        }
        .alert i { margin-top: 1px; flex-shrink: 0; }
        .alert-success { background: var(--success-light); border-color: #bbf7d0; color: var(--success-text); }
        .alert-error   { background: var(--danger-light);  border-color: #fecaca; color: var(--danger-text); }

        /* ─── PAGE HEADER ────────────────────────────────────────── */
        .page-header { margin-bottom: 24px; }
        .page-title   { font-size: 20px; font-weight: 700; letter-spacing: -.4px; margin-bottom: 2px; }
        .page-subtitle{ font-size: 13px; color: var(--text-secondary); }

        /* ─── LAYOUT ─────────────────────────────────────────────── */
        .layout-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 20px;
            align-items: start;
        }

        /* ─── PANEL ──────────────────────────────────────────────── */
        .panel {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .panel-header {
            padding: 16px 20px 14px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 10px;
        }
        .panel-icon {
            width: 32px; height: 32px; border-radius: var(--radius-sm); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 14px;
        }
        .panel-icon.blue  { background: var(--primary-light); color: var(--primary); }
        .panel-icon.green { background: var(--success-light); color: var(--success-text); }
        .panel-title { font-size: 14px; font-weight: 700; }
        .panel-body  { padding: 20px; }

        /* ─── FORM ───────────────────────────────────────────────── */
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .form-group:last-of-type { margin-bottom: 0; }
        .form-label {
            font-size: 12px; font-weight: 600; color: var(--text-secondary); letter-spacing: .02em;
        }
        .form-label .req { color: var(--danger); margin-left: 2px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-md); color: var(--text-primary);
            font-size: 13.5px; font-family: inherit; outline: none;
            transition: all var(--transition); -webkit-appearance: none;
        }
        .form-control:focus {
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }
        .form-control::placeholder { color: var(--text-muted); }
        select.form-control { cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }

        /* File input */
        .file-drop-zone {
            border: 2px dashed var(--border); border-radius: var(--radius-md);
            background: var(--surface-2); padding: 28px 20px;
            text-align: center; cursor: pointer; transition: all var(--transition);
            position: relative;
        }
        .file-drop-zone:hover, .file-drop-zone.dragover {
            border-color: var(--primary); background: var(--primary-light);
        }
        .file-drop-zone input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .file-drop-icon {
            width: 44px; height: 44px; border-radius: var(--radius-md);
            background: var(--surface); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: var(--text-muted);
            margin: 0 auto 12px; transition: all var(--transition);
        }
        .file-drop-zone:hover .file-drop-icon { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
        .file-drop-label { font-size: 13.5px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; }
        .file-drop-hint  { font-size: 12px; color: var(--text-muted); }
        .file-selected-name {
            display: none; align-items: center; gap: 8px;
            padding: 8px 12px; background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-sm); font-size: 12.5px; color: var(--text-secondary);
            margin-top: 10px;
        }
        .file-selected-name.visible { display: flex; }
        .file-selected-name i { color: var(--primary); }

        /* ─── SUBMIT BUTTON ──────────────────────────────────────── */
        .btn-submit {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 11px 20px; margin-top: 20px;
            background: var(--primary); color: #fff;
            border: none; border-radius: var(--radius-md);
            font-size: 14px; font-weight: 600; font-family: inherit;
            cursor: pointer; transition: all var(--transition);
        }
        .btn-submit:hover { background: var(--primary-hover); box-shadow: 0 4px 12px var(--primary-ring); transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        /* ─── TABLE ──────────────────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead tr { border-bottom: 1px solid var(--border); }
        .data-table thead th {
            padding: 9px 16px; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .06em;
            color: var(--text-muted); background: var(--surface-2); text-align: left; white-space: nowrap;
        }
        .data-table tbody tr { border-bottom: 1px solid var(--border); transition: background var(--transition); }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover td { background: var(--primary-light); }
        .data-table tbody td {
            padding: 12px 16px; font-size: 13.5px;
            color: var(--text-primary); vertical-align: middle;
        }

        /* ─── FILE ROW ───────────────────────────────────────────── */
        .file-row-cell { display: flex; align-items: center; gap: 10px; }
        .file-row-icon {
            width: 32px; height: 32px; border-radius: var(--radius-sm); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 13px;
        }
        .file-row-icon.pdf   { background: #fef2f2; color: #dc2626; }
        .file-row-icon.doc   { background: var(--primary-light); color: var(--primary); }
        .file-row-icon.img   { background: var(--cyan-light); color: var(--cyan-text); }
        .file-row-icon.other { background: var(--surface-2); color: var(--text-muted); }
        .file-row-name { font-weight: 500; font-size: 13px; word-break: break-all; }

        /* ─── DOWNLOAD BUTTON ────────────────────────────────────── */
        .btn-download {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 11px; border-radius: var(--radius-sm); font-size: 12px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            background: var(--primary-light); color: var(--primary);
            transition: all var(--transition); white-space: nowrap;
        }
        .btn-download:hover { background: var(--primary); color: #fff; }
        .btn-download i { font-size: 11px; }

        /* ─── EMPTY STATE ────────────────────────────────────────── */
        .empty-state {
            padding: 40px 20px; text-align: center;
            display: flex; flex-direction: column; align-items: center; gap: 6px;
        }
        .empty-icon-wrap {
            width: 48px; height: 48px; border-radius: var(--radius-md);
            background: var(--surface-2);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: var(--text-muted); margin-bottom: 4px;
        }
        .empty-title { font-size: 14px; font-weight: 600; }
        .empty-sub   { font-size: 12.5px; color: var(--text-secondary); }

        /* ─── DATE CHIP ──────────────────────────────────────────── */
        .date-chip {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12.5px; color: var(--text-secondary);
        }
        .date-chip i { font-size: 11px; color: var(--text-muted); }

        /* ─── MOBILE OVERLAY ─────────────────────────────────────── */
        .overlay { display: none; position: fixed; inset:0; background: rgba(15,23,42,.4); z-index:30; backdrop-filter: blur(2px); }
        .overlay.visible { display: block; }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width: 1100px) {
            .layout-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { position: fixed; top:0; left:0; bottom:0; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: var(--shadow-xl); }
            .hamburger { display: flex; }
            .content { padding: 20px 16px; }
            .topbar { padding: 0 16px; }
            .user-name, .user-role { display: none; }
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ─── SIDEBAR ─── -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-mark"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="logo-text">SIMAKA</div>
    </div>
    <div class="sidebar-section">
        <div class="sidebar-section-label">Menu Mahasiswa</div>
        <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="daftar_kegiatan.php" class="nav-item"><i class="fa-solid fa-calendar-plus"></i> Pendaftaran</a>
        <a href="tugas.php" class="nav-item active"><i class="fa-solid fa-upload"></i> Upload Tugas</a>
        <a href="riwayat.php" class="nav-item"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
    </div>
    <div class="sidebar-footer">
        <div class="status-dot"></div>
        <span class="status-text">Online · v2.5.0</span>
    </div>
</aside>

<!-- ─── MAIN ─── -->
<div class="main">

    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Toggle menu">
                <i class="fa-solid fa-bars" style="font-size:16px;"></i>
            </button>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="dashboard.php" class="breadcrumb-link">
                    <i class="fa-solid fa-house" style="font-size:12px;"></i>
                </a>
                <span class="breadcrumb-sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Upload Tugas</span>
            </nav>
        </div>
        <div class="topbar-right">
            <div class="user-pill">
                <div class="user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                <div>
                    <div class="user-name"><?= htmlspecialchars($user['nama']) ?></div>
                    <div class="user-role">Mahasiswa</div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </a>
        </div>
    </header>

    <div class="content animate-in">

        <!-- Alerts -->
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= htmlspecialchars($success) ?></span>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">Upload Tugas / Laporan</div>
            <div class="page-subtitle">Upload file tugas atau laporan untuk kegiatan yang kamu ikuti</div>
        </div>

        <div class="layout-grid">

            <!-- Panel Kiri: Form Upload -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-icon blue"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                    <span class="panel-title">Upload File Baru</span>
                </div>
                <div class="panel-body">
                    <form method="POST" action="proses_upload_tugas.php" enctype="multipart/form-data" id="uploadForm">

                        <div class="form-group">
                            <label class="form-label">Pilih Kegiatan <span class="req">*</span></label>
                            <select name="pendaftaran_id" class="form-control" required>
                                <option value="">— Pilih kegiatan —</option>
                                <?php foreach ($kegiatan_saya as $k): ?>
                                <option value="<?= $k['pendaftaran_id'] ?>">
                                    <?= htmlspecialchars($k['judul']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($kegiatan_saya)): ?>
                            <p style="font-size:12px;color:var(--text-muted);margin-top:6px;">
                                <i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>
                                Kamu belum mendaftar kegiatan. <a href="daftar_kegiatan.php" style="color:var(--primary);font-weight:600;">Daftar sekarang</a>
                            </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">File Tugas <span class="req">*</span></label>
                            <div class="file-drop-zone" id="dropZone">
                                <input type="file" name="file" required id="fileInput" onchange="handleFileChange(this)">
                                <div class="file-drop-icon">
                                    <i class="fa-solid fa-file-arrow-up"></i>
                                </div>
                                <div class="file-drop-label">Klik untuk pilih file</div>
                                <div class="file-drop-hint">PDF, DOC, DOCX, XLS, JPG, PNG — maks. 10 MB</div>
                            </div>
                            <div class="file-selected-name" id="fileSelectedName">
                                <i class="fa-solid fa-file-lines"></i>
                                <span id="fileSelectedText"></span>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            Upload Sekarang
                        </button>

                    </form>
                </div>
            </div>

            <!-- Panel Kanan: Daftar File -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-icon green"><i class="fa-solid fa-folder-open"></i></div>
                    <span class="panel-title">File Terupload</span>
                    <?php if (count($tugas) > 0): ?>
                    <span style="margin-left:auto;font-size:11px;font-weight:600;color:var(--text-muted);background:var(--surface-2);padding:2px 8px;border-radius:999px;">
                        <?= count($tugas) ?> file
                    </span>
                    <?php endif; ?>
                </div>

                <?php if (count($tugas) > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>File</th>
                                <th>Kegiatan</th>
                                <th>Waktu Upload</th>
                                <th style="width:90px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tugas as $t):
                                $ext = strtolower(pathinfo($t['nama_file'], PATHINFO_EXTENSION));
                                if ($ext === 'pdf')                             { $ic = 'pdf';   $fa = 'fa-file-pdf'; }
                                elseif (in_array($ext, ['doc','docx']))         { $ic = 'doc';   $fa = 'fa-file-word'; }
                                elseif (in_array($ext, ['jpg','jpeg','png','gif','webp'])) { $ic = 'img'; $fa = 'fa-image'; }
                                else                                            { $ic = 'other'; $fa = 'fa-file'; }
                            ?>
                            <tr>
                                <td>
                                    <div class="file-row-cell">
                                        <div class="file-row-icon <?= $ic ?>">
                                            <i class="fa-solid <?= $fa ?>"></i>
                                        </div>
                                        <span class="file-row-name"><?= htmlspecialchars($t['nama_file']) ?></span>
                                    </div>
                                </td>
                                <td style="color:var(--text-secondary);font-size:13px;">
                                    <?= htmlspecialchars($t['judul']) ?>
                                </td>
                                <td>
                                    <div class="date-chip">
                                        <i class="fa-regular fa-clock"></i>
                                        <?= date('d M Y H:i', strtotime($t['uploaded_at'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?= htmlspecialchars($t['path_file']) ?>" class="btn-download" download>
                                        <i class="fa-solid fa-download"></i> Unduh
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon-wrap"><i class="fa-solid fa-inbox"></i></div>
                    <div class="empty-title">Belum ada file</div>
                    <div class="empty-sub">File yang kamu upload akan muncul di sini.</div>
                </div>
                <?php endif; ?>
            </div>

        </div><!-- /.layout-grid -->
    </div><!-- /.content -->
</div><!-- /.main -->

<script>
    // ─── SIDEBAR ──────────────────────────────────────────────────
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('visible');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('visible');
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

    // ─── FILE INPUT DISPLAY ───────────────────────────────────────
    function handleFileChange(input) {
        const nameEl  = document.getElementById('fileSelectedName');
        const textEl  = document.getElementById('fileSelectedText');
        if (input.files && input.files[0]) {
            textEl.textContent = input.files[0].name;
            nameEl.classList.add('visible');
        } else {
            nameEl.classList.remove('visible');
        }
    }

    // ─── DRAG & DROP HIGHLIGHT ────────────────────────────────────
    const dropZone = document.getElementById('dropZone');
    dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop',      e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const input = document.getElementById('fileInput');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            handleFileChange(input);
        }
    });
</script>
</body>
</html>