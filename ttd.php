<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
require_once 'includes/config.php';
$user = $_SESSION['user'];
$ttdList = $pdo->query("SELECT * FROM kegiatan WHERE ttd_path IS NOT NULL ORDER BY tanggal DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TTD Digital — SIMAKA</title>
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
            --danger:         #ef4444;
            --danger-light:   #fef2f2;
            --danger-text:    #b91c1c;
            --cyan:           #06b6d4;
            --cyan-light:     #ecfeff;
            --cyan-text:      #0e7490;
            --violet:         #7c3aed;

            --shadow-sm:  0 1px 2px rgba(0,0,0,.05);
            --shadow-md:  0 4px 12px rgba(0,0,0,.08);
            --shadow-lg:  0 12px 32px rgba(0,0,0,.10);
            --shadow-xl:  0 24px 56px rgba(0,0,0,.14);

            --radius-sm:  8px;
            --radius-md:  12px;
            --radius-lg:  16px;
            --radius-xl:  20px;
            --radius-full: 999px;

            --transition: 0.2s cubic-bezier(0.4,0,0.2,1);
            --sidebar-w: 260px;
        }

        /* ─── RESET ──────────────────────────────────────────────── */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            background: var(--background);
            color: var(--text-primary);
            display: flex;
            height: 100vh;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }

        /* ─── SIDEBAR ────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 40;
            transition: transform var(--transition);
        }
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 18px;
            border-bottom: 1px solid var(--border);
        }
        .logo-mark {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--cyan) 100%);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px; flex-shrink: 0;
            box-shadow: 0 4px 12px var(--primary-ring);
        }
        .logo-text { font-size: 17px; font-weight: 700; color: var(--text-primary); letter-spacing: -.4px; }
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
            transition: all var(--transition); margin-bottom: 1px; position: relative;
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
        .breadcrumb-sep { color: var(--border); font-size: 10px; }
        .breadcrumb-current { color: var(--text-primary); font-weight: 600; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .user-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 14px 6px 6px; border: 1px solid var(--border);
            border-radius: var(--radius-full); background: var(--surface);
            transition: all var(--transition);
        }
        .user-pill:hover { border-color: var(--border-focus); box-shadow: var(--shadow-sm); }
        .user-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; color: var(--text-primary); }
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
        .content { flex: 1; padding: 28px 32px; overflow-y: auto; background: var(--background); }

        /* ─── PAGE TOOLBAR ───────────────────────────────────────── */
        .page-toolbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; gap: 16px;
        }
        .page-title {
            font-size: 20px; font-weight: 700; color: var(--text-primary);
            letter-spacing: -.4px; margin-bottom: 2px;
        }
        .page-subtitle { font-size: 13px; color: var(--text-secondary); }

        /* ─── BUTTONS ────────────────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 16px; border-radius: var(--radius-md); font-size: 13.5px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            transition: all var(--transition); white-space: nowrap;
        }
        .btn i { font-size: 13px; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); box-shadow: 0 4px 12px var(--primary-ring); transform: translateY(-1px); }
        .btn-primary:active { transform: translateY(0); }
        .btn-outline {
            background: var(--surface); color: var(--text-secondary);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { background: var(--surface-2); color: var(--text-primary); }

        /* Inline action buttons */
        .btn-action {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 10px; border-radius: 8px; font-size: 12px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            transition: all var(--transition);
        }
        .btn-action i { font-size: 11px; }
        .btn-action-view   { background: var(--cyan-light);    color: var(--cyan-text); }
        .btn-action-view:hover   { background: var(--cyan);    color: #fff; }
        .btn-action-download { background: var(--primary-light); color: var(--primary); }
        .btn-action-download:hover { background: var(--primary); color: #fff; }

        /* ─── TABLE CARD ─────────────────────────────────────────── */
        .table-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .table-card-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px; border-bottom: 1px solid var(--border);
            gap: 12px; flex-wrap: wrap;
        }
        .table-search-wrap { position: relative; }
        .table-search-wrap i {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 13px; pointer-events: none;
        }
        .table-search-input {
            padding: 8px 12px 8px 34px;
            border: 1px solid var(--border); border-radius: var(--radius-md);
            background: var(--surface-2); font-size: 13px; font-family: inherit;
            color: var(--text-primary); outline: none; transition: all var(--transition);
            width: 220px;
        }
        .table-search-input:focus { border-color: var(--border-focus); background: var(--surface); box-shadow: 0 0 0 3px var(--primary-ring); }
        .table-search-input::placeholder { color: var(--text-muted); }
        .table-length-select {
            padding: 8px 12px; border: 1px solid var(--border); border-radius: var(--radius-md);
            background: var(--surface-2); font-size: 13px; font-family: inherit;
            color: var(--text-secondary); outline: none; cursor: pointer;
            transition: border-color var(--transition);
        }
        .table-length-select:focus { border-color: var(--border-focus); }
        .table-meta-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        /* ─── DATATABLE OVERRIDES ────────────────────────────────── */
        #ttdTable_wrapper .dataTables_filter,
        #ttdTable_wrapper .dataTables_length { display: none; }
        #ttdTable_wrapper .dataTables_info {
            font-size: 12px; color: var(--text-muted); padding: 14px 20px 0;
        }
        #ttdTable_wrapper .dataTables_paginate { padding: 12px 20px; }
        #ttdTable_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px; padding: 0 8px;
            border-radius: var(--radius-sm); font-size: 13px; font-weight: 500;
            cursor: pointer; border: 1px solid transparent !important;
            color: var(--text-secondary) !important; background: transparent;
            transition: all var(--transition); margin: 0 2px;
        }
        #ttdTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--surface-2) !important; color: var(--text-primary) !important;
        }
        #ttdTable_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important; color: #fff !important;
            border-color: var(--primary) !important;
        }
        #ttdTable_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: .35; cursor: not-allowed;
        }
        #ttdTable_wrapper .dataTables_paginate .ellipsis { color: var(--text-muted); }

        table.dataTable {
            width: 100% !important; border-collapse: collapse !important;
            border-spacing: 0 !important;
        }
        table.dataTable thead tr { border-bottom: 1px solid var(--border); }
        table.dataTable thead th {
            background: var(--surface-2) !important; color: var(--text-muted) !important;
            font-size: 11px !important; font-weight: 600 !important;
            text-transform: uppercase; letter-spacing: .06em;
            padding: 10px 16px !important; white-space: nowrap;
            border-bottom: 1px solid var(--border) !important;
            user-select: none;
        }
        table.dataTable thead th.sorting::after,
        table.dataTable thead th.sorting_asc::after,
        table.dataTable thead th.sorting_desc::after { opacity: .5; font-size: 10px; }
        table.dataTable tbody tr {
            transition: background var(--transition);
            border-bottom: 1px solid var(--border);
        }
        table.dataTable tbody tr:last-child { border-bottom: none; }
        table.dataTable tbody tr:hover td { background: var(--primary-light) !important; }
        table.dataTable tbody td {
            background: var(--surface) !important;
            color: var(--text-primary) !important;
            font-size: 13.5px !important; padding: 13px 16px !important;
            vertical-align: middle !important; border: none !important;
        }

        /* ─── BADGE ──────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600; letter-spacing: .01em;
        }
        .badge i { font-size: 10px; }
        .badge-cyan   { background: var(--cyan-light);  color: var(--cyan-text); }
        .badge-violet { background: #f5f3ff;             color: #6d28d9; }

        .actions-cell { display: flex; align-items: center; gap: 6px; }

        /* ─── TTD PREVIEW THUMB ──────────────────────────────────── */
        .ttd-thumb {
            width: 64px; height: 40px;
            object-fit: contain;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            display: block;
            cursor: pointer;
            transition: border-color var(--transition);
        }
        .ttd-thumb:hover { border-color: var(--primary); }

        /* ─── MODAL ──────────────────────────────────────────────── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(15,23,42,.45); z-index: 100;
            justify-content: center; align-items: center;
            backdrop-filter: blur(4px); padding: 20px;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-xl); padding: 0;
            width: 100%; max-width: 520px; max-height: 90vh;
            overflow: hidden; display: flex; flex-direction: column;
            box-shadow: var(--shadow-xl);
            animation: modalIn .25s cubic-bezier(.16,1,.3,1);
        }
        @keyframes modalIn {
            from { opacity: 0; transform: translateY(12px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 22px 24px 20px; border-bottom: 1px solid var(--border); flex-shrink: 0;
        }
        .modal-title { font-size: 17px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; }
        .modal-subtitle { font-size: 12px; color: var(--text-secondary); margin-top: 1px; }
        .modal-close {
            width: 32px; height: 32px; background: var(--surface-2);
            border: none; border-radius: var(--radius-sm); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-secondary); transition: all var(--transition); flex-shrink: 0;
        }
        .modal-close:hover { background: var(--border); color: var(--text-primary); }
        .modal-body { padding: 24px; overflow-y: auto; flex: 1; }
        .modal-footer {
            padding: 16px 24px; border-top: 1px solid var(--border);
            display: flex; gap: 10px; justify-content: flex-end; flex-shrink: 0;
        }

        /* ─── TTD PREVIEW IN MODAL ───────────────────────────────── */
        .ttd-preview-wrap {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 24px;
            display: flex; align-items: center; justify-content: center;
            min-height: 200px;
        }
        .ttd-preview-wrap img {
            max-width: 100%; max-height: 280px;
            object-fit: contain; display: block;
        }
        .ttd-meta { margin-top: 16px; display: flex; flex-direction: column; gap: 10px; }
        .ttd-meta-row {
            display: flex; align-items: center; gap: 10px;
            font-size: 13px;
        }
        .ttd-meta-label {
            width: 100px; flex-shrink: 0;
            font-size: 11px; font-weight: 600; text-transform: uppercase;
            letter-spacing: .06em; color: var(--text-muted);
        }
        .ttd-meta-value { color: var(--text-primary); font-weight: 500; }

        /* ─── EMPTY STATE ────────────────────────────────────────── */
        .empty-state {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; padding: 64px 24px; text-align: center;
        }
        .empty-icon {
            width: 52px; height: 52px; background: var(--surface-2);
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: var(--text-muted); margin-bottom: 14px;
        }
        .empty-title { font-size: 15px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; }
        .empty-desc  { font-size: 13px; color: var(--text-secondary); max-width: 280px; line-height: 1.6; }

        /* ─── ANIMATE IN ─────────────────────────────────────────── */
        .animate-in { animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar, .modal-body::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track, .modal-body::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb, .modal-body::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ─── MOBILE OVERLAY ─────────────────────────────────────── */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.4); z-index: 30; backdrop-filter: blur(2px); }
        .overlay.visible { display: block; }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { position: fixed; top: 0; left: 0; bottom: 0; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: var(--shadow-xl); }
            .hamburger { display: flex; }
            .content { padding: 20px 16px; }
            .topbar { padding: 0 16px; }
            .user-name, .user-role { display: none; }
            .page-toolbar { flex-direction: column; align-items: flex-start; }
            .actions-cell { flex-wrap: wrap; }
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
        <a href="dokumen.php" class="nav-item"><i class="fa-solid fa-file-lines"></i> Dokumen</a>
        <a href="ttd.php" class="nav-item active"><i class="fa-solid fa-signature"></i> TTD Digital</a>
        <a href="laporan.php" class="nav-item"><i class="fa-solid fa-chart-bar"></i> Laporan</a>
        <a href="media.php" class="nav-item"><i class="fa-solid fa-photo-film"></i> Media</a>
           <?php if ($user['role'] === 'admin'): ?>
        <a href="users.php" class="nav-item">
            <i class="fa-solid fa-users-gear"></i> Manajemen User
        </a>
        <?php endif; ?>
    </div>
    <div class="sidebar-footer">
        <div class="status-dot"></div>
        <span class="status-text">Online · v2.5.0</span>
    </div>
</aside>

<!-- ─── MAIN ─── -->
<div class="main">

    <!-- TOPBAR -->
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
                <span class="breadcrumb-current">TTD Digital</span>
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

    <!-- CONTENT -->
    <div class="content animate-in">

        <!-- Page Toolbar -->
        <div class="page-toolbar">
            <div>
                <div class="page-title">Tanda Tangan Digital</div>
                <div class="page-subtitle">Daftar tanda tangan digital dari kegiatan yang tercatat</div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-meta-row">
                    <select class="table-length-select" id="customLength" onchange="changeLength(this.value)">
                        <option value="10">10 per halaman</option>
                        <option value="25">25 per halaman</option>
                        <option value="50">50 per halaman</option>
                    </select>
                </div>
                <div class="table-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="table-search-input" placeholder="Cari kegiatan…" id="customSearch">
                </div>
            </div>

            <?php if (empty($ttdList)): ?>
            <div class="empty-state">
                <div class="empty-icon"><i class="fa-solid fa-signature"></i></div>
                <div class="empty-title">Belum ada tanda tangan</div>
                <p class="empty-desc">Tanda tangan digital akan muncul di sini setelah kegiatan memiliki TTD yang diunggah.</p>
            </div>
            <?php else: ?>
            <div style="overflow-x:auto;">
                <table id="ttdTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:80px;">Preview</th>
                            <th>Judul Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ttdList as $t): ?>
                        <tr>
                            <td>
                                <img
                                    class="ttd-thumb"
                                    src="<?= htmlspecialchars($t['ttd_path']) ?>"
                                    alt="TTD <?= htmlspecialchars($t['judul']) ?>"
                                    onclick="viewTTD('<?= htmlspecialchars($t['ttd_path'], ENT_QUOTES) ?>', '<?= htmlspecialchars($t['judul'], ENT_QUOTES) ?>', '<?= date('d M Y', strtotime($t['tanggal'])) ?>')"
                                >
                            </td>
                            <td style="font-weight:500;"><?= htmlspecialchars($t['judul']) ?></td>
                            <td style="color:var(--text-secondary);"><?= date('d M Y', strtotime($t['tanggal'])) ?></td>
                            <td>
                                <span class="badge badge-cyan">
                                    <i class="fa-solid fa-circle-check"></i> Tersedia
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <button class="btn-action btn-action-view"
                                        onclick="viewTTD('<?= htmlspecialchars($t['ttd_path'], ENT_QUOTES) ?>', '<?= htmlspecialchars($t['judul'], ENT_QUOTES) ?>', '<?= date('d M Y', strtotime($t['tanggal'])) ?>')">
                                        <i class="fa-regular fa-eye"></i> Lihat
                                    </button>
                                    <a href="<?= htmlspecialchars($t['ttd_path']) ?>" download
                                        class="btn-action btn-action-download">
                                        <i class="fa-solid fa-download"></i> Unduh
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div id="dtInfo" style="display:flex;justify-content:space-between;align-items:center;padding:12px 20px 16px;border-top:1px solid var(--border);flex-wrap:wrap;gap:8px;">
                <div id="dtInfoText" style="font-size:12px;color:var(--text-muted);"></div>
                <div id="ttdTable_paginate"></div>
            </div>
            <?php endif; ?>
        </div>

    </div><!-- /.content -->
</div><!-- /.main -->

<!-- ─── MODAL LIHAT TTD ─── -->
<div class="modal-overlay" id="viewModal">
    <div class="modal">
        <div class="modal-header">
            <div>
                <div class="modal-title">Tanda Tangan Digital</div>
                <div class="modal-subtitle" id="viewModalSubtitle">Detail tanda tangan kegiatan</div>
            </div>
            <button class="modal-close" onclick="closeViewModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="ttd-preview-wrap">
                <img id="viewModalImg" src="" alt="Tanda tangan digital">
            </div>
            <div class="ttd-meta">
                <div class="ttd-meta-row">
                    <span class="ttd-meta-label">Judul</span>
                    <span class="ttd-meta-value" id="viewModalJudul">—</span>
                </div>
                <div class="ttd-meta-row">
                    <span class="ttd-meta-label">Tanggal</span>
                    <span class="ttd-meta-value" id="viewModalTanggal">—</span>
                </div>
                <div class="ttd-meta-row">
                    <span class="ttd-meta-label">Status</span>
                    <span class="badge badge-cyan"><i class="fa-solid fa-circle-check"></i> Tersedia</span>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeViewModal()">Tutup</button>
            <a id="viewModalDownload" href="#" download class="btn btn-primary">
                <i class="fa-solid fa-download"></i> Unduh TTD
            </a>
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
        if (e.key === 'Escape') { closeSidebar(); closeViewModal(); }
    });

    // ─── DATATABLE ────────────────────────────────────────────────
    <?php if (!empty($ttdList)): ?>
    let dt;
    $(document).ready(function() {
        dt = $('#ttdTable').DataTable({
            pagingType: 'simple_numbers',
            dom: 'rtip',
            drawCallback: function() {
                const info = this.api().page.info();
                const start = info.start + 1, end = info.end, total = info.recordsDisplay;
                $('#dtInfoText').text(
                    total > 0
                        ? `Menampilkan ${start}–${end} dari ${total} data`
                        : 'Tidak ada data ditemukan'
                );
                $('#ttdTable_paginate').appendTo('#dtInfo').show();
            }
        });
        $('#customSearch').on('input', function() { dt.search(this.value).draw(); });
    });
    function changeLength(v) { dt.page.len(parseInt(v)).draw(); }
    <?php endif; ?>

    // ─── VIEW MODAL ───────────────────────────────────────────────
    function viewTTD(url, judul, tanggal) {
        document.getElementById('viewModalImg').src        = url;
        document.getElementById('viewModalJudul').textContent   = judul;
        document.getElementById('viewModalTanggal').textContent = tanggal;
        document.getElementById('viewModalSubtitle').textContent = judul;
        document.getElementById('viewModalDownload').href   = url;
        document.getElementById('viewModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeViewModal() {
        document.getElementById('viewModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    document.getElementById('viewModal').addEventListener('click', function(e) {
        if (e.target === this) closeViewModal();
    });
</script>
</body>
</html>