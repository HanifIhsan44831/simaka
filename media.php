<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
require_once 'includes/config.php';
$user = $_SESSION['user'];
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media — SIMAKA</title>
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
            --violet-light:   #f5f3ff;
            --violet-text:    #6d28d9;
            --amber:          #f59e0b;
            --amber-light:    #fffbeb;
            --amber-text:     #92400e;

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
            display: flex; flex-direction: column; flex-shrink: 0;
            z-index: 40; transition: transform var(--transition);
        }
        .sidebar-logo {
            display: flex; align-items: center; gap: 12px;
            padding: 20px 20px 18px; border-bottom: 1px solid var(--border);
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
        .user-name  { font-size: 13px; font-weight: 600; color: var(--text-primary); }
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

        /* ─── ALERTS ─────────────────────────────────────────────── */
        .alert {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 16px; border-radius: var(--radius-md);
            margin-bottom: 20px; font-size: 13.5px; font-weight: 500;
            border: 1px solid transparent;
        }
        .alert i { margin-top: 1px; flex-shrink: 0; font-size: 15px; }
        .alert-error   { background: var(--danger-light);  border-color: #fecaca; color: var(--danger-text); }
        .alert-success { background: var(--success-light); border-color: #bbf7d0; color: var(--success-text); }

        /* ─── PAGE TOOLBAR ───────────────────────────────────────── */
        .page-toolbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; gap: 16px;
        }
        .page-title   { font-size: 20px; font-weight: 700; color: var(--text-primary); letter-spacing: -.4px; margin-bottom: 2px; }
        .page-subtitle{ font-size: 13px; color: var(--text-secondary); }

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
        .btn-danger-outline {
            background: var(--danger-light); color: var(--danger);
            border: 1px solid #fecaca;
        }
        .btn-danger-outline:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

        /* Inline action buttons */
        .btn-action {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 10px; border-radius: 8px; font-size: 12px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            transition: all var(--transition);
        }
        .btn-action i { font-size: 11px; }
        .btn-action-view   { background: var(--cyan-light);   color: var(--cyan-text); }
        .btn-action-view:hover   { background: var(--cyan);   color: #fff; }
        .btn-action-delete { background: var(--danger-light); color: var(--danger); }
        .btn-action-delete:hover { background: var(--danger); color: #fff; }

        /* ─── TABLE CARD ─────────────────────────────────────────── */
        .table-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm);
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
            padding: 8px 12px 8px 34px; border: 1px solid var(--border);
            border-radius: var(--radius-md); background: var(--surface-2);
            font-size: 13px; font-family: inherit; color: var(--text-primary);
            outline: none; transition: all var(--transition); width: 220px;
        }
        .table-search-input:focus { border-color: var(--border-focus); background: var(--surface); box-shadow: 0 0 0 3px var(--primary-ring); }
        .table-search-input::placeholder { color: var(--text-muted); }
        .table-length-select {
            padding: 8px 12px; border: 1px solid var(--border); border-radius: var(--radius-md);
            background: var(--surface-2); font-size: 13px; font-family: inherit;
            color: var(--text-secondary); outline: none; cursor: pointer;
        }
        .table-meta-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        /* ─── DATATABLE OVERRIDES ────────────────────────────────── */
        #mediaTable_wrapper .dataTables_filter,
        #mediaTable_wrapper .dataTables_length { display: none; }
        #mediaTable_wrapper .dataTables_paginate { padding: 12px 20px; }
        #mediaTable_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px; padding: 0 8px;
            border-radius: var(--radius-sm); font-size: 13px; font-weight: 500;
            cursor: pointer; border: 1px solid transparent !important;
            color: var(--text-secondary) !important; background: transparent;
            transition: all var(--transition); margin: 0 2px;
        }
        #mediaTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--surface-2) !important; color: var(--text-primary) !important;
        }
        #mediaTable_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important; color: #fff !important;
            border-color: var(--primary) !important;
        }
        #mediaTable_wrapper .dataTables_paginate .paginate_button.disabled { opacity: .35; cursor: not-allowed; }

        table.dataTable { width: 100% !important; border-collapse: collapse !important; border-spacing: 0 !important; }
        table.dataTable thead tr { border-bottom: 1px solid var(--border); }
        table.dataTable thead th {
            background: var(--surface-2) !important; color: var(--text-muted) !important;
            font-size: 11px !important; font-weight: 600 !important;
            text-transform: uppercase; letter-spacing: .06em;
            padding: 10px 16px !important; white-space: nowrap;
            border-bottom: 1px solid var(--border) !important; user-select: none;
        }
        table.dataTable thead th.sorting::after,
        table.dataTable thead th.sorting_asc::after,
        table.dataTable thead th.sorting_desc::after { opacity: .5; font-size: 10px; }
        table.dataTable tbody tr { transition: background var(--transition); border-bottom: 1px solid var(--border); }
        table.dataTable tbody tr:last-child { border-bottom: none; }
        table.dataTable tbody tr:hover td { background: var(--primary-light) !important; }
        table.dataTable tbody td {
            background: var(--surface) !important; color: var(--text-primary) !important;
            font-size: 13.5px !important; padding: 13px 16px !important;
            vertical-align: middle !important; border: none !important;
        }

        /* ─── BADGE ──────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600;
        }
        .badge i { font-size: 10px; }
        .badge-cyan   { background: var(--cyan-light);   color: var(--cyan-text); }
        .badge-violet { background: var(--violet-light); color: var(--violet-text); }
        .badge-amber  { background: var(--amber-light);  color: var(--amber-text); }

        .actions-cell { display: flex; align-items: center; gap: 6px; }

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
        .modal-wide { max-width: 760px; }
        @keyframes modalIn {
            from { opacity: 0; transform: translateY(12px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 22px 24px 20px; border-bottom: 1px solid var(--border); flex-shrink: 0;
        }
        .modal-title    { font-size: 17px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; }
        .modal-subtitle { font-size: 12px; color: var(--text-secondary); margin-top: 1px; }
        .modal-close {
            width: 32px; height: 32px; background: var(--surface-2);
            border: none; border-radius: var(--radius-sm); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-secondary); transition: all var(--transition); flex-shrink: 0;
        }
        .modal-close:hover { background: var(--border); color: var(--text-primary); }
        .modal-body   { padding: 24px; overflow-y: auto; flex: 1; }
        .modal-footer {
            padding: 16px 24px; border-top: 1px solid var(--border);
            display: flex; gap: 10px; justify-content: flex-end; flex-shrink: 0;
        }

        /* ─── FORM ───────────────────────────────────────────────── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-label {
            font-size: 12px; font-weight: 600; color: var(--text-secondary); letter-spacing: .02em;
        }
        .form-label .required { color: var(--danger); margin-left: 2px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-md); color: var(--text-primary);
            font-size: 13.5px; font-family: inherit; outline: none;
            transition: all var(--transition); -webkit-appearance: none;
        }
        .form-control:focus { border-color: var(--border-focus); box-shadow: 0 0 0 3px var(--primary-ring); }
        .form-control::placeholder { color: var(--text-muted); }

        /* File upload */
        .file-upload-area {
            border: 2px dashed var(--border); border-radius: var(--radius-md);
            padding: 28px 20px; text-align: center; cursor: pointer;
            transition: all var(--transition); color: var(--text-muted);
            background: var(--surface-2);
        }
        .file-upload-area:hover { border-color: var(--primary); background: var(--primary-light); color: var(--primary); }
        .file-upload-area i { font-size: 26px; margin-bottom: 8px; display: block; }
        .file-upload-area p { font-size: 13px; font-weight: 500; margin-bottom: 2px; }
        .file-upload-area span { font-size: 11px; }
        .file-name-display {
            margin-top: 10px; padding: 8px 12px;
            background: var(--surface-2); border: 1px solid var(--border);
            border-radius: var(--radius-sm); font-size: 12.5px; color: var(--text-secondary);
            display: none; align-items: center; gap: 8px;
        }
        .file-name-display.visible { display: flex; }
        .file-name-display i { color: var(--primary); font-size: 13px; }

        /* Preview area */
        .preview-wrap {
            background: var(--surface-2); border: 1px solid var(--border);
            border-radius: var(--radius-md); padding: 20px;
            display: flex; align-items: center; justify-content: center;
            min-height: 180px;
        }
        .preview-wrap video,
        .preview-wrap audio,
        .preview-wrap img { max-width: 100%; border-radius: var(--radius-sm); }
        .preview-wrap audio { width: 100%; }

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
            .form-grid { grid-template-columns: 1fr; }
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
        <a href="ttd.php" class="nav-item"><i class="fa-solid fa-signature"></i> TTD Digital</a>
        <a href="laporan.php" class="nav-item"><i class="fa-solid fa-chart-bar"></i> Laporan</a>
        <a href="media.php" class="nav-item active"><i class="fa-solid fa-photo-film"></i> Media</a>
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
                <span class="breadcrumb-current">Media</span>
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

        <!-- Alerts -->
        <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= htmlspecialchars($success) ?></span>
        </div>
        <?php endif; ?>

        <!-- Page Toolbar -->
        <div class="page-toolbar">
            <div>
                <div class="page-title">Video, Animasi & Audio</div>
                <div class="page-subtitle">Kelola seluruh file media kegiatan</div>
            </div>
            <button class="btn btn-primary" onclick="openUploadModal()">
                <i class="fa-solid fa-plus"></i> Upload Media
            </button>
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
                    <input type="text" class="table-search-input" placeholder="Cari media…" id="customSearch">
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table id="mediaTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Tanggal Upload</th>
                            <th style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM media ORDER BY uploaded_at DESC");
                        while ($row = $stmt->fetch()):
                            if ($row['tipe'] === 'video') {
                                $badgeClass = 'badge-cyan';
                                $badgeIcon  = 'fa-video';
                            } elseif ($row['tipe'] === 'audio') {
                                $badgeClass = 'badge-violet';
                                $badgeIcon  = 'fa-headphones';
                            } else {
                                $badgeClass = 'badge-amber';
                                $badgeIcon  = 'fa-film';
                            }
                        ?>
                        <tr>
                            <td style="font-weight:500;"><?= htmlspecialchars($row['judul']) ?></td>
                            <td>
                                <span class="badge <?= $badgeClass ?>">
                                    <i class="fa-solid <?= $badgeIcon ?>"></i>
                                    <?= ucfirst(htmlspecialchars($row['tipe'])) ?>
                                </span>
                            </td>
                            <td style="color:var(--text-secondary);"><?= date('d M Y', strtotime($row['uploaded_at'])) ?></td>
                            <td>
                                <div class="actions-cell">
                                    <button class="btn-action btn-action-view"
                                        onclick="previewMedia('<?= htmlspecialchars($row['tipe'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['path_file'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['judul'], ENT_QUOTES) ?>')">
                                        <i class="fa-regular fa-eye"></i> Lihat
                                    </button>
                                    <button class="btn-action btn-action-delete" onclick="deleteMedia(<?= $row['id'] ?>)">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div id="dtInfo" style="display:flex;justify-content:space-between;align-items:center;padding:12px 20px 16px;border-top:1px solid var(--border);flex-wrap:wrap;gap:8px;">
                <div id="dtInfoText" style="font-size:12px;color:var(--text-muted);"></div>
                <div id="mediaTable_paginate"></div>
            </div>
        </div>

    </div><!-- /.content -->
</div><!-- /.main -->

<!-- ─── MODAL UPLOAD ─── -->
<div class="modal-overlay" id="uploadModal">
    <div class="modal">
        <div class="modal-header">
            <div>
                <div class="modal-title">Upload Media</div>
                <div class="modal-subtitle">Tambah file video, audio, atau animasi baru</div>
            </div>
            <button class="modal-close" onclick="closeUploadModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <form method="POST" action="proses_media.php" enctype="multipart/form-data" id="uploadForm">
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Judul <span class="required">*</span></label>
                        <input type="text" class="form-control" name="judul" placeholder="Nama file media" required>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Tipe Media <span class="required">*</span></label>
                        <select class="form-control" name="tipe">
                            <option value="video">Video</option>
                            <option value="audio">Audio</option>
                            <option value="animasi">Animasi</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">File <span class="required">*</span></label>
                        <div class="file-upload-area" onclick="document.getElementById('mediaFile').click()">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p>Klik untuk pilih file</p>
                            <span>MP4, MP3, GIF, WebM — maks. 50 MB</span>
                        </div>
                        <input type="file" id="mediaFile" name="file" required style="display:none"
                            onchange="showFileName(this)">
                        <div class="file-name-display" id="fileNameDisplay">
                            <i class="fa-solid fa-file-lines"></i>
                            <span id="fileNameText"></span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeUploadModal()">Batal</button>
            <button type="submit" form="uploadForm" class="btn btn-primary">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload
            </button>
        </div>
    </div>
</div>

<!-- ─── MODAL PREVIEW ─── -->
<div class="modal-overlay" id="previewModal">
    <div class="modal modal-wide">
        <div class="modal-header">
            <div>
                <div class="modal-title" id="previewTitle">Preview Media</div>
                <div class="modal-subtitle" id="previewSubtitle">—</div>
            </div>
            <button class="modal-close" onclick="closePreviewModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="preview-wrap" id="previewContent"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closePreviewModal()">Tutup</button>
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
        if (e.key === 'Escape') { closeSidebar(); closeUploadModal(); closePreviewModal(); }
    });

    // ─── DATATABLE ────────────────────────────────────────────────
    let dt;
    $(document).ready(function() {
        dt = $('#mediaTable').DataTable({
            pagingType: 'simple_numbers',
            dom: 'rtip',
            drawCallback: function() {
                const info  = this.api().page.info();
                const start = info.start + 1, end = info.end, total = info.recordsDisplay;
                $('#dtInfoText').text(
                    total > 0
                        ? `Menampilkan ${start}–${end} dari ${total} data`
                        : 'Tidak ada data ditemukan'
                );
                $('#mediaTable_paginate').appendTo('#dtInfo').show();
            }
        });
        $('#customSearch').on('input', function() { dt.search(this.value).draw(); });
    });
    function changeLength(v) { dt.page.len(parseInt(v)).draw(); }

    // ─── UPLOAD MODAL ─────────────────────────────────────────────
    function openUploadModal() {
        document.getElementById('uploadModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeUploadModal() {
        document.getElementById('uploadModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    document.getElementById('uploadModal').addEventListener('click', function(e) {
        if (e.target === this) closeUploadModal();
    });

    function showFileName(input) {
        if (input.files && input.files[0]) {
            const display = document.getElementById('fileNameDisplay');
            document.getElementById('fileNameText').textContent = input.files[0].name;
            display.classList.add('visible');
        }
    }

    // ─── PREVIEW MODAL ────────────────────────────────────────────
    function previewMedia(type, path, judul) {
        let html = '';
        const typeLabel = { video: 'Video', audio: 'Audio', animasi: 'Animasi' }[type] || type;
        if (type === 'video') {
            html = `<video controls autoplay style="max-width:100%; border-radius:8px;"><source src="${path}">Browser tidak mendukung video.</video>`;
        } else if (type === 'audio') {
            html = `<audio controls autoplay style="width:100%;"><source src="${path}">Browser tidak mendukung audio.</audio>`;
        } else {
            html = `<img src="${path}" alt="${judul}" style="max-width:100%; border-radius:8px;">`;
        }
        document.getElementById('previewContent').innerHTML  = html;
        document.getElementById('previewTitle').textContent  = judul;
        document.getElementById('previewSubtitle').textContent = typeLabel;
        document.getElementById('previewModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closePreviewModal() {
        // stop media playback before closing
        const wrap = document.getElementById('previewContent');
        wrap.querySelectorAll('video, audio').forEach(el => { el.pause(); el.src = ''; });
        wrap.innerHTML = '';
        document.getElementById('previewModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    document.getElementById('previewModal').addEventListener('click', function(e) {
        if (e.target === this) closePreviewModal();
    });

    // ─── DELETE ───────────────────────────────────────────────────
    function deleteMedia(id) {
        if (confirm('Hapus media ini? Tindakan tidak dapat dibatalkan.')) {
            window.location.href = 'proses_media.php?delete=' + id;
        }
    }
</script>
</body>
</html>