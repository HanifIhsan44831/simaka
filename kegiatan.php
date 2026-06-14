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
    <title>Kegiatan — SIMAKA</title>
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

        /* ─── ALERTS ─────────────────────────────────────────────── */
        .alert {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 16px; border-radius: var(--radius-md);
            margin-bottom: 20px; font-size: 13.5px; font-weight: 500;
            border: 1px solid transparent;
        }
        .alert i { margin-top: 1px; flex-shrink: 0; font-size: 15px; }
        .alert-error  { background: var(--danger-light);  border-color: #fecaca; color: var(--danger-text); }
        .alert-success{ background: var(--success-light); border-color: #bbf7d0; color: var(--success-text); }

        /* ─── PAGE TOOLBAR ───────────────────────────────────────── */
        .page-toolbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; gap: 16px;
        }
        .page-title-group { }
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
        .btn-danger { background: var(--danger-light); color: var(--danger); border: 1px solid #fecaca; }
        .btn-danger:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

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
        .btn-action-edit   { background: var(--primary-light); color: var(--primary); }
        .btn-action-edit:hover   { background: var(--primary); color: #fff; }
        .btn-action-delete { background: var(--danger-light);  color: var(--danger); }
        .btn-action-delete:hover { background: var(--danger);  color: #fff; }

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
        .table-meta-row {
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
        }

        /* ─── CUSTOM DATATABLE STYLES ────────────────────────────── */
        #kegiatanTable_wrapper .dataTables_filter,
        #kegiatanTable_wrapper .dataTables_length { display: none; } /* using custom controls */
        #kegiatanTable_wrapper .dataTables_info {
            font-size: 12px; color: var(--text-muted); padding: 14px 20px 0;
        }
        #kegiatanTable_wrapper .dataTables_paginate {
            padding: 12px 20px;
        }
        #kegiatanTable_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px; padding: 0 8px;
            border-radius: var(--radius-sm); font-size: 13px; font-weight: 500;
            cursor: pointer; border: 1px solid transparent !important;
            color: var(--text-secondary) !important; background: transparent;
            transition: all var(--transition); margin: 0 2px;
        }
        #kegiatanTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--surface-2) !important; color: var(--text-primary) !important;
        }
        #kegiatanTable_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important; color: #fff !important;
            border-color: var(--primary) !important;
        }
        #kegiatanTable_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: .35; cursor: not-allowed;
        }
        #kegiatanTable_wrapper .dataTables_paginate .ellipsis { color: var(--text-muted); }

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
        table.dataTable tbody td.text-muted { color: var(--text-muted) !important; }

        /* ─── BADGE ──────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600; letter-spacing: .01em;
        }
        .badge-cyan   { background: var(--cyan-light);    color: var(--cyan-text); }
        .badge-muted  { background: var(--surface-2);     color: var(--text-muted); }
        .badge i { font-size: 10px; }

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
            width: 100%; max-width: 580px; max-height: 90vh;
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
        .modal-title-group { }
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

        /* ─── FORM ───────────────────────────────────────────────── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-label {
            font-size: 12px; font-weight: 600; color: var(--text-secondary);
            letter-spacing: .02em;
        }
        .form-label .required { color: var(--danger); margin-left: 2px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-md); color: var(--text-primary);
            font-size: 13.5px; font-family: inherit; outline: none;
            transition: all var(--transition);
            -webkit-appearance: none;
        }
        .form-control:focus { border-color: var(--border-focus); box-shadow: 0 0 0 3px var(--primary-ring); }
        .form-control::placeholder { color: var(--text-muted); }
        textarea.form-control { resize: vertical; min-height: 90px; line-height: 1.6; }

        /* File upload */
        .file-upload-area {
            border: 2px dashed var(--border); border-radius: var(--radius-md);
            padding: 24px 20px; text-align: center; cursor: pointer;
            transition: all var(--transition); color: var(--text-muted);
            background: var(--surface-2);
        }
        .file-upload-area:hover { border-color: var(--primary); background: var(--primary-light); color: var(--primary); }
        .file-upload-area i { font-size: 24px; margin-bottom: 8px; display: block; }
        .file-upload-area p { font-size: 13px; font-weight: 500; margin-bottom: 2px; }
        .file-upload-area span { font-size: 11px; color: var(--text-muted); }
        .file-list { display: flex; flex-direction: column; gap: 6px; margin-top: 10px; }
        .file-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 12px; background: var(--surface-2); border: 1px solid var(--border);
            border-radius: var(--radius-sm); font-size: 12.5px; color: var(--text-secondary);
        }
        .file-item i { color: var(--primary); font-size: 13px; }

        /* TTD section */
        .ttd-trigger-row { display: flex; align-items: center; gap: 12px; }
        .ttd-status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12px; font-weight: 600; color: var(--text-muted); padding: 4px 0;
        }
        .ttd-status-badge.saved { color: var(--success-text); }
        .ttd-status-badge.saved i { color: var(--success); }

        /* ─── TTD CANVAS MODAL ───────────────────────────────────── */
        .ttd-modal { max-width: 680px; }
        .canvas-wrapper {
            border: 2px solid var(--border); border-radius: var(--radius-md);
            overflow: hidden; background: #fff; cursor: crosshair;
        }
        #ttdCanvas { display: block; width: 100%; height: 220px; cursor: crosshair; }
        .canvas-hint {
            text-align: center; font-size: 12px; color: var(--text-muted);
            margin-top: 8px;
        }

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
        <a href="kegiatan.php" class="nav-item active"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
        <a href="dokumen.php" class="nav-item"><i class="fa-solid fa-file-lines"></i> Dokumen</a>
        <a href="ttd.php" class="nav-item"><i class="fa-solid fa-signature"></i> TTD Digital</a>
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
                <span class="breadcrumb-current">Kegiatan</span>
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
            <div class="page-title-group">
                <div class="page-title">Daftar Kegiatan</div>
                <div class="page-subtitle">Kelola semua kegiatan dan dokumen terkait</div>
            </div>
            <button class="btn btn-primary" onclick="openModal()">
                <i class="fa-solid fa-plus"></i> Tambah Kegiatan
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
                    <input type="text" class="table-search-input" placeholder="Cari kegiatan…" id="customSearch">
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table id="kegiatanTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Judul Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>TTD</th>
                            <th style="width:180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
                        while ($row = $stmt->fetch()):
                        ?>
                        <tr>
                            <td style="font-weight:500;"><?= htmlspecialchars($row['judul']) ?></td>
                            <td style="color:var(--text-secondary);"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td style="color:var(--text-secondary);"><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                            <td>
                                <?php if ($row['ttd_path']): ?>
                                    <span class="badge badge-cyan"><i class="fa-solid fa-circle-check"></i> Ada</span>
                                <?php else: ?>
                                    <span class="badge badge-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="detail_kegiatan.php?id=<?= $row['id'] ?>" class="btn-action btn-action-view">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </a>
                                    <button class="btn-action btn-action-edit" onclick="editKegiatan(<?= $row['id'] ?>)">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <button class="btn-action btn-action-delete" onclick="deleteKegiatan(<?= $row['id'] ?>)">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div id="dtInfo" style="display:flex;justify-content:space-between;align-items:center;padding:12px 20px 16px;border-top:1px solid var(--border);margin-top:0;flex-wrap:wrap;gap:8px;">
                <div id="dtInfoText" style="font-size:12px;color:var(--text-muted);"></div>
                <div id="kegiatanTable_paginate"></div>
            </div>
        </div>

    </div><!-- /.content -->
</div><!-- /.main -->

<!-- ─── MODAL TAMBAH/EDIT ─── -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title-group">
                <div class="modal-title" id="modalTitle">Tambah Kegiatan</div>
                <div class="modal-subtitle">Isi informasi kegiatan di bawah ini</div>
            </div>
            <button class="modal-close" onclick="closeModal()" aria-label="Tutup modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <form method="POST" action="proses_kegiatan.php" enctype="multipart/form-data" id="kegiatanForm">
                <input type="hidden" name="id" id="kegiatanId">

                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Judul Kegiatan <span class="required">*</span></label>
                        <input type="text" class="form-control" name="judul" id="judul" placeholder="Masukkan judul kegiatan" required>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" placeholder="Deskripsi singkat kegiatan…"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal <span class="required">*</span></label>
                        <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="lokasi" id="lokasi" placeholder="Tempat pelaksanaan">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Penyelenggara</label>
                        <input type="text" class="form-control" name="penyelenggara" id="penyelenggara" placeholder="Nama penyelenggara">
                    </div>

                    <!-- File upload -->
                    <div class="form-group full">
                        <label class="form-label">Upload Dokumen</label>
                        <div class="file-upload-area" onclick="document.getElementById('fileInput').click()">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p>Klik untuk pilih file</p>
                            <span>PDF, DOC, DOCX, XLS, XLSX — maks. 10 MB</span>
                        </div>
                        <input type="file" id="fileInput" name="files[]" multiple style="display:none" onchange="displayFileNames()">
                        <div class="file-list" id="fileList"></div>
                    </div>

                    <!-- TTD -->
                    <div class="form-group full">
                        <label class="form-label">Tanda Tangan Digital</label>
                        <div class="ttd-trigger-row">
                            <button type="button" class="btn btn-outline" onclick="openTTDModal()">
                                <i class="fa-solid fa-signature"></i> Buka Canvas TTD
                            </button>
                            <span class="ttd-status-badge" id="ttdStatus">
                                <i class="fa-regular fa-clock"></i> Belum ada TTD
                            </span>
                        </div>
                        <input type="hidden" name="ttd_base64" id="ttdBase64">
                    </div>
                </div><!-- /.form-grid -->
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal()">Batal</button>
            <button type="submit" form="kegiatanForm" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Kegiatan
            </button>
        </div>
    </div>
</div>

<!-- ─── MODAL TTD ─── -->
<div class="modal-overlay" id="ttdModalOverlay">
    <div class="modal ttd-modal">
        <div class="modal-header">
            <div class="modal-title-group">
                <div class="modal-title">Tanda Tangan Digital</div>
                <div class="modal-subtitle">Tanda tangan di area bawah menggunakan mouse atau stylus</div>
            </div>
            <button class="modal-close" onclick="closeTTDModal()" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="canvas-wrapper">
                <canvas id="ttdCanvas" width="620" height="220"></canvas>
            </div>
            <p class="canvas-hint"><i class="fa-solid fa-pen-nib" style="margin-right:5px;"></i>Tanda tangan di area putih di atas</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="undoCanvas()">
                <i class="fa-solid fa-rotate-left"></i> Undo
            </button>
            <button type="button" class="btn btn-outline" onclick="clearCanvas()">
                <i class="fa-solid fa-eraser"></i> Hapus Semua
            </button>
            <button type="button" class="btn btn-primary" onclick="saveTTD()">
                <i class="fa-solid fa-check"></i> Simpan TTD
            </button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    // ─── SIDEBAR TOGGLE ───────────────────────────────────────────
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('visible');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('visible');
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

    // ─── DATATABLE ────────────────────────────────────────────────
    let dt;
    $(document).ready(function() {
        dt = $('#kegiatanTable').DataTable({
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data" },
            pagingType: 'simple_numbers',
            dom: 'rtip',
            drawCallback: function(settings) {
                const info = this.api().page.info();
                const start = info.start + 1, end = info.end, total = info.recordsDisplay;
                $('#dtInfoText').text(total > 0 ? `Menampilkan ${start}–${end} dari ${total} data` : 'Tidak ada data ditemukan');
                // move paginate
                $('#kegiatanTable_paginate').appendTo('#dtInfo').show();
            }
        });
        // Custom search
        $('#customSearch').on('input', function() { dt.search(this.value).draw(); });
    });
    function changeLength(v) { dt.page.len(parseInt(v)).draw(); }

    // ─── MODAL ────────────────────────────────────────────────────
    function openModal(id=null) {
        document.getElementById('modalOverlay').classList.add('active');
        if (!id) {
            document.getElementById('kegiatanForm').reset();
            document.getElementById('kegiatanId').value = '';
            document.getElementById('ttdBase64').value = '';
            document.getElementById('fileList').innerHTML = '';
            resetTTDStatus();
            document.getElementById('modalTitle').textContent = 'Tambah Kegiatan';
        }
    }
    function closeModal() { document.getElementById('modalOverlay').classList.remove('active'); }
    function resetTTDStatus() {
        const el = document.getElementById('ttdStatus');
        el.className = 'ttd-status-badge';
        el.innerHTML = '<i class="fa-regular fa-clock"></i> Belum ada TTD';
    }

    async function editKegiatan(id) {
        const resp = await fetch('proses_kegiatan.php?get=' + id);
        const data = await resp.json();
        if (data) {
            document.getElementById('kegiatanId').value = data.id;
            document.getElementById('judul').value = data.judul;
            document.getElementById('deskripsi').value = data.deskripsi || '';
            document.getElementById('tanggal').value = data.tanggal;
            document.getElementById('lokasi').value = data.lokasi || '';
            document.getElementById('penyelenggara').value = data.penyelenggara || '';
            document.getElementById('modalTitle').textContent = 'Edit Kegiatan';
            document.getElementById('modalOverlay').classList.add('active');
        }
    }
    function deleteKegiatan(id) {
        if (confirm('Hapus kegiatan ini? Tindakan tidak dapat dibatalkan.')) {
            window.location.href = 'proses_kegiatan.php?delete=' + id;
        }
    }

    // ─── FILE DISPLAY ─────────────────────────────────────────────
    function displayFileNames() {
        const input = document.getElementById('fileInput');
        const list  = document.getElementById('fileList');
        list.innerHTML = '';
        Array.from(input.files).forEach(file => {
            const item = document.createElement('div');
            item.className = 'file-item';
            item.innerHTML = `<i class="fa-solid fa-file-lines"></i><span>${file.name}</span>`;
            list.appendChild(item);
        });
    }

    // ─── TTD CANVAS ───────────────────────────────────────────────
    const canvas = document.getElementById('ttdCanvas');
    const ctx = canvas.getContext('2d');
    let drawing = false, undoStack = [];

    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth   = 2.5;
    ctx.lineCap     = 'round';
    ctx.lineJoin    = 'round';

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width  / rect.width;
        const scaleY = canvas.height / rect.height;
        if (e.touches) {
            return { x: (e.touches[0].clientX - rect.left) * scaleX, y: (e.touches[0].clientY - rect.top) * scaleY };
        }
        return { x: (e.clientX - rect.left) * scaleX, y: (e.clientY - rect.top) * scaleY };
    }

    canvas.addEventListener('mousedown',  start);
    canvas.addEventListener('mousemove',  draw);
    canvas.addEventListener('mouseup',    stop);
    canvas.addEventListener('mouseleave', stop);
    canvas.addEventListener('touchstart', e => { e.preventDefault(); start(e); }, { passive: false });
    canvas.addEventListener('touchmove',  e => { e.preventDefault(); draw(e);  }, { passive: false });
    canvas.addEventListener('touchend',   stop);

    function start(e) {
        drawing = true;
        undoStack.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
        const p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    }
    function draw(e) {
        if (!drawing) return;
        const p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
    }
    function stop() { drawing = false; }
    function clearCanvas() { ctx.clearRect(0, 0, canvas.width, canvas.height); undoStack = []; }
    function undoCanvas() { if (undoStack.length) ctx.putImageData(undoStack.pop(), 0, 0); }

    function openTTDModal()  { document.getElementById('ttdModalOverlay').classList.add('active'); }
    function closeTTDModal() { document.getElementById('ttdModalOverlay').classList.remove('active'); }

    function saveTTD() {
        document.getElementById('ttdBase64').value = canvas.toDataURL('image/png');
        const el = document.getElementById('ttdStatus');
        el.className = 'ttd-status-badge saved';
        el.innerHTML = '<i class="fa-solid fa-circle-check"></i> TTD tersimpan';
        closeTTDModal();
    }
</script>
</body>
</html>