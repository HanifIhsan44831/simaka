<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
require_once 'includes/config.php';
$user = $_SESSION['user'];
$stmt = $pdo->query("
    SELECT d.*, k.judul AS kegiatan_judul
    FROM dokumen_kegiatan d JOIN kegiatan k ON d.kegiatan_id = k.id
    ORDER BY d.uploaded_at DESC
");
$dokumen = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen — SIMAKA</title>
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
            --warning:        #f59e0b;
            --warning-light:  #fffbeb;
            --warning-text:   #92400e;
            --danger:         #ef4444;
            --danger-light:   #fef2f2;
            --cyan:           #06b6d4;
            --cyan-light:     #ecfeff;
            --cyan-text:      #0e7490;
            --violet:         #7c3aed;
            --violet-light:   #f5f3ff;
            --violet-text:    #5b21b6;
            --orange:         #f97316;
            --orange-light:   #fff7ed;
            --orange-text:    #9a3412;

            --shadow-sm:  0 1px 2px rgba(0,0,0,.05);
            --shadow-md:  0 4px 12px rgba(0,0,0,.08);
            --shadow-lg:  0 12px 32px rgba(0,0,0,.10);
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
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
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
        .user-name  { font-size: 13px; font-weight: 600; }
        .user-role  { font-size: 10px; color: var(--text-muted); }
        .btn-logout {
            display: inline-flex; align-items: center; gap: 7px;
            background: transparent; border: 1px solid var(--border);
            padding: 8px 14px; border-radius: var(--radius-md);
            color: var(--text-secondary); font-size: 13px; font-weight: 500;
            font-family: inherit; cursor: pointer; transition: all var(--transition);
        }
        .btn-logout:hover { background: var(--danger-light); border-color: #fca5a5; color: var(--danger); }

        /* ─── CONTENT ────────────────────────────────────────────── */
        .content { flex: 1; padding: 28px 32px; overflow-y: auto; background: var(--background); }
        .animate-in { animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

        /* ─── PAGE TOOLBAR ───────────────────────────────────────── */
        .page-toolbar {
            display: flex; justify-content: space-between; align-items: flex-end;
            margin-bottom: 24px; gap: 16px; flex-wrap: wrap;
        }
        .page-title { font-size: 20px; font-weight: 700; letter-spacing: -.4px; margin-bottom: 2px; }
        .page-subtitle { font-size: 13px; color: var(--text-secondary); }

        /* ─── TABLE CARD ─────────────────────────────────────────── */
        .table-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm);
        }
        .table-card-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 20px; border-bottom: 1px solid var(--border);
            gap: 12px; flex-wrap: wrap;
        }
        .table-controls { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .table-length-select {
            padding: 7px 12px; border: 1px solid var(--border); border-radius: var(--radius-md);
            background: var(--surface-2); font-size: 13px; font-family: inherit;
            color: var(--text-secondary); outline: none; cursor: pointer;
            transition: border-color var(--transition);
        }
        .table-length-select:focus { border-color: var(--border-focus); }
        .table-search-wrap { position: relative; }
        .table-search-wrap i {
            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 12px; pointer-events: none;
        }
        .table-search-input {
            padding: 8px 12px 8px 32px; border: 1px solid var(--border);
            border-radius: var(--radius-md); background: var(--surface-2);
            font-size: 13px; font-family: inherit; color: var(--text-primary);
            outline: none; transition: all var(--transition); width: 220px;
        }
        .table-search-input:focus {
            border-color: var(--border-focus); background: var(--surface);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }
        .table-search-input::placeholder { color: var(--text-muted); }

        /* ─── DATATABLE OVERRIDES ────────────────────────────────── */
        #dokumenTable_wrapper .dataTables_filter,
        #dokumenTable_wrapper .dataTables_length { display: none; }
        #dokumenTable_wrapper .dataTables_info { display: none; }
        #dokumenTable_wrapper .dataTables_paginate {
            display: flex; gap: 4px; align-items: center;
        }
        #dokumenTable_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px; padding: 0 8px;
            border-radius: var(--radius-sm); font-size: 13px; font-weight: 500;
            cursor: pointer; border: 1px solid transparent !important;
            color: var(--text-secondary) !important; background: transparent;
            transition: all var(--transition); margin: 0;
        }
        #dokumenTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--surface-2) !important; color: var(--text-primary) !important;
        }
        #dokumenTable_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important; color: #fff !important;
            border-color: var(--primary) !important;
        }
        #dokumenTable_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: .35; cursor: not-allowed; pointer-events: none;
        }

        table.dataTable { width: 100% !important; border-collapse: collapse !important; border-spacing: 0 !important; }
        table.dataTable thead tr { border-bottom: 1px solid var(--border); }
        table.dataTable thead th {
            background: var(--surface-2) !important; color: var(--text-muted) !important;
            font-size: 11px !important; font-weight: 600 !important;
            text-transform: uppercase; letter-spacing: .06em;
            padding: 10px 16px !important; white-space: nowrap;
            border-bottom: 1px solid var(--border) !important; user-select: none;
        }
        table.dataTable tbody tr { border-bottom: 1px solid var(--border); transition: background var(--transition); }
        table.dataTable tbody tr:last-child { border-bottom: none; }
        table.dataTable tbody tr:hover td { background: var(--primary-light) !important; }
        table.dataTable tbody td {
            background: var(--surface) !important; color: var(--text-primary) !important;
            font-size: 13.5px !important; padding: 13px 16px !important;
            vertical-align: middle !important; border: none !important;
        }

        /* ─── TABLE FOOTER ROW ───────────────────────────────────── */
        .table-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 20px; border-top: 1px solid var(--border);
            flex-wrap: wrap; gap: 8px;
        }
        .table-info-text { font-size: 12px; color: var(--text-muted); }

        /* ─── FILE ICON + NAME ───────────────────────────────────── */
        .file-name-cell { display: flex; align-items: center; gap: 10px; }
        .file-icon {
            width: 34px; height: 34px; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }
        .file-icon.pdf    { background: #fef2f2; color: #dc2626; }
        .file-icon.image  { background: var(--cyan-light); color: var(--cyan-text); }
        .file-icon.doc    { background: var(--primary-light); color: var(--primary); }
        .file-icon.xls    { background: var(--success-light); color: var(--success-text); }
        .file-icon.ppt    { background: var(--orange-light); color: var(--orange-text); }
        .file-icon.zip    { background: var(--warning-light); color: var(--warning-text); }
        .file-icon.other  { background: var(--surface-2); color: var(--text-muted); }
        .file-name-text { font-weight: 500; font-size: 13.5px; color: var(--text-primary); word-break: break-all; }
        .file-name-meta { font-size: 11px; color: var(--text-muted); margin-top: 1px; }

        /* ─── BADGES ─────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600; letter-spacing: .01em;
        }
        .badge-pdf    { background: #fef2f2;            color: #dc2626; }
        .badge-image  { background: var(--cyan-light);  color: var(--cyan-text); }
        .badge-doc    { background: var(--primary-light); color: var(--primary); }
        .badge-xls    { background: var(--success-light); color: var(--success-text); }
        .badge-ppt    { background: var(--orange-light); color: var(--orange-text); }
        .badge-zip    { background: var(--warning-light); color: var(--warning-text); }
        .badge-other  { background: var(--surface-2);   color: var(--text-muted); }

        /* ─── ACTION BUTTONS ─────────────────────────────────────── */
        .btn-action {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 11px; border-radius: var(--radius-sm); font-size: 12px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            transition: all var(--transition); text-decoration: none; white-space: nowrap;
        }
        .btn-action i { font-size: 11px; }
        .btn-action-view     { background: var(--cyan-light);    color: var(--cyan-text); }
        .btn-action-view:hover   { background: var(--cyan);      color: #fff; }
        .btn-action-download { background: var(--primary-light); color: var(--primary); }
        .btn-action-download:hover { background: var(--primary); color: #fff; }

        /* ─── KEGIATAN CHIP ──────────────────────────────────────── */
        .kegiatan-chip {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12.5px; color: var(--text-secondary);
        }
        .kegiatan-chip i { color: var(--text-muted); font-size: 11px; }

        /* ─── MODAL ──────────────────────────────────────────────── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(15,23,42,.55); z-index: 100;
            justify-content: center; align-items: center;
            backdrop-filter: blur(6px); padding: 20px;
        }
        .modal-overlay.active { display: flex; }
        .modal-shell {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-xl); overflow: hidden;
            box-shadow: var(--shadow-xl); position: relative;
            animation: modalIn .25s cubic-bezier(.16,1,.3,1);
            display: flex; flex-direction: column;
        }
        @keyframes modalIn {
            from { opacity:0; transform:scale(.96) translateY(8px); }
            to   { opacity:1; transform:scale(1)   translateY(0); }
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 20px; border-bottom: 1px solid var(--border); flex-shrink: 0;
        }
        .modal-header-title { font-size: 15px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .modal-header-title i { color: var(--text-muted); font-size: 14px; }
        .modal-close {
            width: 30px; height: 30px; background: var(--surface-2);
            border: none; border-radius: var(--radius-sm); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-secondary); transition: all var(--transition); flex-shrink: 0;
        }
        .modal-close:hover { background: var(--border); color: var(--text-primary); }

        /* Image modal */
        .image-modal { max-width: min(90vw, 900px); max-height: 90vh; }
        .image-modal-body { padding: 16px; overflow: auto; text-align: center; }
        .image-modal-body img { max-width: 100%; max-height: calc(90vh - 80px); border-radius: var(--radius-md); display: block; margin: 0 auto; }

        /* PDF modal */
        .pdf-modal { width: min(88vw, 1100px); height: 88vh; }
        .pdf-modal-body { flex: 1; overflow: hidden; }
        .pdf-modal-body iframe { display: block; width: 100%; height: 100%; border: none; }

        /* ─── EMPTY STATE ────────────────────────────────────────── */
        .empty-state {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; padding: 64px 20px; text-align: center;
        }
        .empty-icon {
            width: 64px; height: 64px; background: var(--surface-2);
            border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center;
            font-size: 26px; color: var(--text-muted); margin-bottom: 16px;
        }
        .empty-title { font-size: 16px; font-weight: 600; margin-bottom: 6px; }
        .empty-sub { font-size: 13px; color: var(--text-secondary); }

        /* ─── MOBILE OVERLAY ─────────────────────────────────────── */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.4); z-index: 30; backdrop-filter: blur(2px); }
        .overlay.visible { display: block; }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { position: fixed; top:0; left:0; bottom:0; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: var(--shadow-xl); }
            .overlay.visible { display: block; }
            .hamburger { display: flex; }
            .content { padding: 20px 16px; }
            .topbar { padding: 0 16px; }
            .user-name, .user-role { display: none; }
            .table-search-input { width: 160px; }
        }
        @media (max-width: 480px) {
            .table-card-header { flex-direction: column; align-items: stretch; }
            .table-search-input { width: 100%; }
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
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="kegiatan.php" class="nav-item"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
        <a href="dokumen.php" class="nav-item active"><i class="fa-solid fa-file-lines"></i> Dokumen</a>
        <a href="ttd.php" class="nav-item"><i class="fa-solid fa-signature"></i> TTD Digital</a>
        <a href="laporan.php" class="nav-item"><i class="fa-solid fa-chart-bar"></i> Laporan</a>
        <a href="media.php" class="nav-item"><i class="fa-solid fa-photo-film"></i> Media</a>
        <?php if ($user['role'] === 'admin'): ?>
        <a href="users.php" class="nav-item"><i class="fa-solid fa-users-gear"></i> Manajemen User</a>
        <?php endif; ?>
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
                <span class="breadcrumb-current">Dokumen</span>
            </nav>
        </div>
        <div class="topbar-right">
            <div class="user-pill">
                <div class="user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                <div>
                    <div class="user-name"><?= htmlspecialchars($user['nama']) ?></div>
                    <div class="user-role"><?= $user['role'] === 'admin' ? 'Administrator' : 'Mahasiswa' ?></div>
                </div>
            </div>
            <button class="btn-logout" onclick="window.location.href='logout.php'">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </button>
        </div>
    </header>

    <div class="content animate-in">

        <div class="page-toolbar">
            <div>
                <div class="page-title">Semua Dokumen</div>
                <div class="page-subtitle">Dokumen yang terupload dari seluruh kegiatan</div>
            </div>
        </div>

        <?php if (empty($dokumen)): ?>
        <div class="table-card">
            <div class="empty-state">
                <div class="empty-icon"><i class="fa-solid fa-folder-open"></i></div>
                <div class="empty-title">Belum ada dokumen</div>
                <div class="empty-sub">Dokumen akan muncul di sini setelah ditambahkan melalui halaman Kegiatan.</div>
            </div>
        </div>
        <?php else: ?>

        <div class="table-card">
            <div class="table-card-header">
                <div class="table-controls">
                    <select class="table-length-select" id="customLength" onchange="changeLength(this.value)">
                        <option value="10">10 per halaman</option>
                        <option value="25">25 per halaman</option>
                        <option value="50">50 per halaman</option>
                    </select>
                </div>
                <div class="table-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="table-search-input" placeholder="Cari dokumen…" id="customSearch">
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table id="dokumenTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th>Kegiatan</th>
                            <th>Tipe</th>
                            <th>Ukuran</th>
                            <th style="width:130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dokumen as $d):
                            $ext      = strtolower(pathinfo($d['nama_file'], PATHINFO_EXTENSION));
                            $isImage  = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                            $isPDF    = $ext === 'pdf';
                            $isDoc    = in_array($ext, ['doc','docx']);
                            $isXls    = in_array($ext, ['xls','xlsx']);
                            $isPpt    = in_array($ext, ['ppt','pptx']);
                            $isZip    = in_array($ext, ['zip','rar','7z']);

                            if ($isPDF)       { $iconClass = 'pdf';   $iconFA = 'fa-file-pdf';   $badgeClass = 'badge-pdf'; }
                            elseif ($isImage) { $iconClass = 'image'; $iconFA = 'fa-image';       $badgeClass = 'badge-image'; }
                            elseif ($isDoc)   { $iconClass = 'doc';   $iconFA = 'fa-file-word';  $badgeClass = 'badge-doc'; }
                            elseif ($isXls)   { $iconClass = 'xls';   $iconFA = 'fa-file-excel'; $badgeClass = 'badge-xls'; }
                            elseif ($isPpt)   { $iconClass = 'ppt';   $iconFA = 'fa-file-powerpoint'; $badgeClass = 'badge-ppt'; }
                            elseif ($isZip)   { $iconClass = 'zip';   $iconFA = 'fa-file-zipper';$badgeClass = 'badge-zip'; }
                            else              { $iconClass = 'other'; $iconFA = 'fa-file';        $badgeClass = 'badge-other'; }

                            $sizeKB = round($d['ukuran'] / 1024, 1);
                            $sizeFmt = $sizeKB >= 1000
                                ? round($sizeKB/1024, 1) . ' MB'
                                : $sizeKB . ' KB';
                        ?>
                        <tr>
                            <td>
                                <div class="file-name-cell">
                                    <div class="file-icon <?= $iconClass ?>">
                                        <i class="fa-solid <?= $iconFA ?>"></i>
                                    </div>
                                    <div>
                                        <div class="file-name-text"><?= htmlspecialchars($d['nama_file']) ?></div>
                                        <div class="file-name-meta"><?= date('d M Y', strtotime($d['uploaded_at'])) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="kegiatan-chip">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    <?= htmlspecialchars($d['kegiatan_judul']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $badgeClass ?>"><?= strtoupper($ext) ?></span>
                            </td>
                            <td style="color:var(--text-secondary); font-size:13px;"><?= $sizeFmt ?></td>
                            <td>
                                <?php if ($isImage): ?>
                                    <button class="btn-action btn-action-view" onclick="previewImage('<?= htmlspecialchars($d['path_file']) ?>')">
                                        <i class="fa-solid fa-eye"></i> Lihat
                                    </button>
                                <?php elseif ($isPDF): ?>
                                    <button class="btn-action btn-action-view" onclick="previewPDF('<?= htmlspecialchars($d['path_file']) ?>')">
                                        <i class="fa-solid fa-eye"></i> Lihat
                                    </button>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($d['path_file']) ?>" class="btn-action btn-action-download" download>
                                        <i class="fa-solid fa-download"></i> Unduh
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info-text" id="dtInfoText"></div>
                <div id="dokumenTable_paginate"></div>
            </div>
        </div>

        <?php endif; ?>

    </div><!-- /.content -->
</div><!-- /.main -->

<!-- ─── IMAGE PREVIEW MODAL ─── -->
<div class="modal-overlay" id="imageModal">
    <div class="modal-shell image-modal">
        <div class="modal-header">
            <div class="modal-header-title">
                <i class="fa-solid fa-image"></i>
                <span id="imageModalTitle">Pratinjau Gambar</span>
            </div>
            <button class="modal-close" onclick="closeImageModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="image-modal-body">
            <img id="imagePreview" src="" alt="Preview">
        </div>
    </div>
</div>

<!-- ─── PDF PREVIEW MODAL ─── -->
<div class="modal-overlay" id="pdfModal">
    <div class="modal-shell pdf-modal">
        <div class="modal-header">
            <div class="modal-header-title">
                <i class="fa-solid fa-file-pdf"></i>
                <span id="pdfModalTitle">Pratinjau PDF</span>
            </div>
            <button class="modal-close" onclick="closePDFModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="pdf-modal-body">
            <iframe id="pdfPreview" src="" title="PDF Preview"></iframe>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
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
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeSidebar();
            closeImageModal();
            closePDFModal();
        }
    });

    // ─── DATATABLE ────────────────────────────────────────────────
    let dt;
    $(document).ready(function() {
        dt = $('#dokumenTable').DataTable({
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data" },
            pagingType: 'simple_numbers',
            dom: 'rtip',
            drawCallback: function() {
                const info  = this.api().page.info();
                const start = info.start + 1, end = info.end, total = info.recordsDisplay;
                $('#dtInfoText').text(
                    total > 0
                        ? `Menampilkan ${start}–${end} dari ${total} dokumen`
                        : 'Tidak ada dokumen ditemukan'
                );
                $('#dokumenTable_paginate').appendTo('#dokumenTable_paginate').show();
            }
        });
        $('#customSearch').on('input', function() { dt.search(this.value).draw(); });
    });
    function changeLength(v) { dt.page.len(parseInt(v)).draw(); }

    // ─── IMAGE MODAL ──────────────────────────────────────────────
    function previewImage(url) {
        document.getElementById('imagePreview').src = url;
        const name = url.split('/').pop();
        document.getElementById('imageModalTitle').textContent = name;
        document.getElementById('imageModal').classList.add('active');
    }
    function closeImageModal() {
        document.getElementById('imageModal').classList.remove('active');
        document.getElementById('imagePreview').src = '';
    }

    // ─── PDF MODAL ────────────────────────────────────────────────
    function previewPDF(url) {
        document.getElementById('pdfPreview').src = url;
        const name = url.split('/').pop();
        document.getElementById('pdfModalTitle').textContent = name;
        document.getElementById('pdfModal').classList.add('active');
    }
    function closePDFModal() {
        document.getElementById('pdfModal').classList.remove('active');
        document.getElementById('pdfPreview').src = '';
    }
</script>
</body>
</html>