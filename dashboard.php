<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once 'includes/config.php';
$user = $_SESSION['user'];

// Statistik ringkasan
$totalKegiatan = $pdo->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn();
$totalDokumen  = $pdo->query("SELECT COUNT(*) FROM dokumen_kegiatan")->fetchColumn();
$totalTTD      = $pdo->query("SELECT COUNT(*) FROM kegiatan WHERE ttd_path IS NOT NULL")->fetchColumn();
$totalMedia    = $pdo->query("SELECT COUNT(*) FROM media")->fetchColumn();

// Kegiatan per bulan (12 bulan terakhir)
$perBulan = $pdo->query("
    SELECT DATE_FORMAT(tanggal,'%b %Y') label, COUNT(*) jumlah
    FROM kegiatan
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(tanggal,'%Y-%m'), DATE_FORMAT(tanggal,'%b %Y')
    ORDER BY MIN(tanggal) ASC
")->fetchAll();

// Dokumen per kegiatan (top 6)
$dokPerKegiatan = $pdo->query("
    SELECT k.judul, COUNT(d.id) jumlah
    FROM kegiatan k
    LEFT JOIN dokumen_kegiatan d ON d.kegiatan_id = k.id
    GROUP BY k.id, k.judul
    ORDER BY jumlah DESC
    LIMIT 6
")->fetchAll();

// Media per tipe
$mediaTipe = $pdo->query("
    SELECT tipe, COUNT(*) jumlah FROM media GROUP BY tipe
")->fetchAll();

// Kegiatan 5 terbaru
$kegiatanTerbaru = $pdo->query("
    SELECT judul, tanggal, lokasi FROM kegiatan ORDER BY tanggal DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SIMAKA</title>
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
            --warning:        #f59e0b;
            --warning-light:  #fffbeb;
            --danger:         #ef4444;
            --danger-light:   #fef2f2;
            --cyan:           #06b6d4;
            --cyan-light:     #ecfeff;
            --cyan-text:      #0e7490;
            --violet:         #7c3aed;
            --violet-light:   #f5f3ff;
            --amber:          #f59e0b;
            --amber-light:    #fffbeb;
            --amber-text:     #92400e;

            --shadow-sm:  0 1px 2px rgba(0,0,0,.05);
            --shadow-md:  0 4px 12px rgba(0,0,0,.08);
            --shadow-lg:  0 12px 32px rgba(0,0,0,.10);
            --shadow-xl:  0 20px 48px rgba(0,0,0,.12);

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
        .sidebar-divider { height: 1px; background: var(--border); margin: 8px 12px; }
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
            transition: all var(--transition); cursor: default;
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

        /* ─── WELCOME CARD ───────────────────────────────────────── */
        .welcome-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 22px 28px;
            margin-bottom: 24px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; position: relative; overflow: hidden;
        }
        .welcome-card::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, var(--primary-light) 0%, transparent 60%);
            pointer-events: none;
        }
        .welcome-body { position: relative; z-index: 1; }
        .welcome-eyebrow {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 600; color: var(--primary);
            background: var(--primary-light); padding: 3px 10px;
            border-radius: var(--radius-full); margin-bottom: 8px;
            text-transform: uppercase; letter-spacing: .03em;
        }
        .welcome-title { font-size: 19px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; margin-bottom: 3px; }
        .welcome-sub   { font-size: 13px; color: var(--text-secondary); }
        .welcome-icon  {
            position: relative; z-index: 1;
            width: 60px; height: 60px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: #fff;
            box-shadow: 0 8px 24px rgba(37,99,235,.25);
        }

        /* ─── STAT CARDS ─────────────────────────────────────────── */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 16px; margin-bottom: 24px;
        }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 18px 20px;
            transition: all var(--transition); position: relative; overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: var(--border-focus); }
        .stat-icon-wrap {
            width: 38px; height: 38px; border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; margin-bottom: 12px;
        }
        .ic-blue   { background: var(--primary-light); color: var(--primary); }
        .ic-green  { background: var(--success-light); color: var(--success); }
        .ic-amber  { background: var(--amber-light);   color: var(--amber-text); }
        .ic-violet { background: var(--violet-light);  color: var(--violet); }
        .stat-value { font-size: 28px; font-weight: 700; color: var(--text-primary); letter-spacing: -.5px; line-height: 1; margin-bottom: 3px; }
        .stat-label { font-size: 12px; color: var(--text-secondary); font-weight: 500; }

        /* ─── CHART GRID ─────────────────────────────────────────── */
        .chart-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        .chart-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px 22px;
            box-shadow: var(--shadow-sm);
        }
        .chart-card-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 20px; gap: 12px;
        }
        .chart-title    { font-size: 14px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px; letter-spacing: -.2px; }
        .chart-subtitle { font-size: 12px; color: var(--text-muted); }
        .chart-wrap { position: relative; width: 100%; }

        /* ─── BOTTOM GRID ────────────────────────────────────────── */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ─── ACTIVITY LIST ──────────────────────────────────────── */
        .activity-list { display: flex; flex-direction: column; gap: 0; }
        .activity-item {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 12px 0; border-bottom: 1px solid var(--border);
        }
        .activity-item:last-child { border-bottom: none; padding-bottom: 0; }
        .activity-dot {
            width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
            margin-top: 5px; background: var(--primary);
        }
        .activity-body { flex: 1; min-width: 0; }
        .activity-title {
            font-size: 13px; font-weight: 600; color: var(--text-primary);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            margin-bottom: 2px;
        }
        .activity-meta { font-size: 11.5px; color: var(--text-muted); display: flex; gap: 8px; align-items: center; }
        .activity-date { font-size: 11px; color: var(--text-muted); white-space: nowrap; }

        /* ─── QUICK LINKS ────────────────────────────────────────── */
        .quick-links { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .quick-link {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 14px; border: 1px solid var(--border);
            border-radius: var(--radius-md); background: var(--surface-2);
            color: var(--text-secondary); font-size: 13px; font-weight: 500;
            transition: all var(--transition); text-decoration: none;
        }
        .quick-link i {
            width: 32px; height: 32px; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
        }
        .quick-link:hover { background: var(--surface); border-color: var(--border-focus); color: var(--text-primary); box-shadow: var(--shadow-sm); transform: translateY(-1px); }
        .ql-blue   i { background: var(--primary-light); color: var(--primary); }
        .ql-cyan   i { background: var(--cyan-light);    color: var(--cyan-text); }
        .ql-violet i { background: var(--violet-light);  color: var(--violet); }
        .ql-amber  i { background: var(--amber-light);   color: var(--amber-text); }
        .ql-green  i { background: var(--success-light); color: var(--success); }
        .ql-red    i { background: var(--danger-light);  color: var(--danger); }

        /* ─── BADGE ──────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 8px; border-radius: var(--radius-full);
            font-size: 11px; font-weight: 600;
        }
        .badge-blue   { background: var(--primary-light); color: var(--primary); }
        .badge-cyan   { background: var(--cyan-light);    color: var(--cyan-text); }
        .badge-muted  { background: var(--surface-2);     color: var(--text-muted); }

        /* ─── ANIMATE ────────────────────────────────────────────── */
        .animate-in { animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .stats-grid .stat-card:nth-child(1) { animation: fadeUp .4s .05s cubic-bezier(.16,1,.3,1) both; }
        .stats-grid .stat-card:nth-child(2) { animation: fadeUp .4s .10s cubic-bezier(.16,1,.3,1) both; }
        .stats-grid .stat-card:nth-child(3) { animation: fadeUp .4s .15s cubic-bezier(.16,1,.3,1) both; }
        .stats-grid .stat-card:nth-child(4) { animation: fadeUp .4s .20s cubic-bezier(.16,1,.3,1) both; }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ─── MOBILE OVERLAY ─────────────────────────────────────── */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.4); z-index: 30; backdrop-filter: blur(2px); }
        .overlay.visible { display: block; }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width: 1100px) {
            .chart-grid   { grid-template-columns: 1fr; }
            .bottom-grid  { grid-template-columns: 1fr; }
            .stats-grid   { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { position: fixed; top: 0; left: 0; bottom: 0; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: var(--shadow-xl); }
            .hamburger { display: flex; }
            .content  { padding: 20px 16px; }
            .topbar   { padding: 0 16px; }
            .user-name, .user-role { display: none; }
            .welcome-icon { display: none; }
        }
        @media (max-width: 480px) {
            .stats-grid   { grid-template-columns: 1fr 1fr; gap: 12px; }
            .quick-links  { grid-template-columns: 1fr; }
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
        <?php if ($user['role'] === 'admin'): ?>
            <!-- ADMIN MENU -->
            <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="kegiatan.php"  class="nav-item"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
            <a href="dokumen.php"   class="nav-item"><i class="fa-solid fa-file-lines"></i> Dokumen</a>
            <a href="ttd.php"       class="nav-item"><i class="fa-solid fa-signature"></i> TTD Digital</a>
            <a href="laporan.php"   class="nav-item"><i class="fa-solid fa-chart-bar"></i> Laporan</a>
            <a href="media.php"     class="nav-item"><i class="fa-solid fa-photo-film"></i> Media</a>
            <div class="sidebar-divider"></div>
            <div class="sidebar-section-label">Admin</div>
            <a href="users.php" class="nav-item"><i class="fa-solid fa-users-gear"></i> Manajemen User</a>
        <?php else: ?>
            <!-- MAHASISWA MENU -->
            <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="daftar_kegiatan.php" class="nav-item"><i class="fa-solid fa-calendar-plus"></i> Pendaftaran Kegiatan</a>
            <a href="tugas.php" class="nav-item"><i class="fa-solid fa-upload"></i> Upload Tugas</a>
            <a href="riwayat.php" class="nav-item"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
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
            <nav class="breadcrumb">
                <a href="dashboard.php" class="breadcrumb-link">
                    <i class="fa-solid fa-house" style="font-size:12px;"></i>
                </a>
                <span class="breadcrumb-sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="breadcrumb-current">Dashboard</span>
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

        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-body">
                <div class="welcome-eyebrow">
                    <i class="fa-solid fa-circle-check" style="font-size:9px;"></i>
                    Selamat Datang Kembali
                </div>
                <div class="welcome-title"><?= htmlspecialchars($user['nama']) ?></div>
                <p class="welcome-sub">Berikut ringkasan aktivitas sistem SIMAKA hari ini.</p>
            </div>
            <div class="welcome-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon-wrap ic-blue"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="stat-value"><?= $totalKegiatan ?></div>
                <div class="stat-label">Total Kegiatan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon-wrap ic-green"><i class="fa-solid fa-file-lines"></i></div>
                <div class="stat-value"><?= $totalDokumen ?></div>
                <div class="stat-label">Total Dokumen</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon-wrap ic-amber"><i class="fa-solid fa-signature"></i></div>
                <div class="stat-value"><?= $totalTTD ?></div>
                <div class="stat-label">Tanda Tangan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon-wrap ic-violet"><i class="fa-solid fa-photo-film"></i></div>
                <div class="stat-value"><?= $totalMedia ?></div>
                <div class="stat-label">File Media</div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="chart-grid">

            <!-- Bar Chart — Kegiatan per Bulan -->
            <div class="chart-card">
                <div class="chart-card-header">
                    <div>
                        <div class="chart-title">Kegiatan per Bulan</div>
                        <div class="chart-subtitle">12 bulan terakhir</div>
                    </div>
                    <span class="badge badge-blue"><i class="fa-solid fa-chart-bar" style="font-size:9px;"></i> Bar</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="chartKegiatan" height="220"></canvas>
                </div>
            </div>

            <!-- Doughnut — Media per Tipe -->
            <div class="chart-card">
                <div class="chart-card-header">
                    <div>
                        <div class="chart-title">Distribusi Media</div>
                        <div class="chart-subtitle">per tipe file</div>
                    </div>
                    <span class="badge badge-cyan"><i class="fa-solid fa-chart-pie" style="font-size:9px;"></i> Pie</span>
                </div>
                <div class="chart-wrap" style="display:flex; align-items:center; justify-content:center;">
                    <canvas id="chartMedia" height="220" style="max-height:220px;"></canvas>
                </div>
            </div>

        </div>

        <!-- Bottom Row -->
        <div class="bottom-grid">

            <!-- Line Chart — Dokumen per Kegiatan -->
            <div class="chart-card">
                <div class="chart-card-header">
                    <div>
                        <div class="chart-title">Dokumen per Kegiatan</div>
                        <div class="chart-subtitle">Top 6 kegiatan terbanyak dokumen</div>
                    </div>
                    <span class="badge badge-muted"><i class="fa-solid fa-chart-line" style="font-size:9px;"></i> Line</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="chartDokumen" height="200"></canvas>
                </div>
            </div>

            <!-- Kegiatan Terbaru -->
            <div class="chart-card">
                <div class="chart-card-header">
                    <div>
                        <div class="chart-title">Kegiatan Terbaru</div>
                        <div class="chart-subtitle">5 kegiatan terakhir ditambahkan</div>
                    </div>
                    <a href="kegiatan.php" style="font-size:12px; color:var(--primary); font-weight:600; white-space:nowrap;">
                        Lihat semua <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                    </a>
                </div>
                <div class="activity-list">
                    <?php foreach ($kegiatanTerbaru as $k): ?>
                    <div class="activity-item">
                        <div class="activity-dot"></div>
                        <div class="activity-body">
                            <div class="activity-title"><?= htmlspecialchars($k['judul']) ?></div>
                            <div class="activity-meta">
                                <i class="fa-regular fa-calendar" style="font-size:10px;"></i>
                                <?= date('d M Y', strtotime($k['tanggal'])) ?>
                                <?php if ($k['lokasi']): ?>
                                <i class="fa-solid fa-location-dot" style="font-size:10px;"></i>
                                <?= htmlspecialchars($k['lokasi']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($kegiatanTerbaru)): ?>
                    <div style="text-align:center; padding:32px 0; color:var(--text-muted);">
                        <i class="fa-solid fa-calendar-xmark" style="font-size:22px; display:block; margin-bottom:8px; opacity:.4;"></i>
                        Belum ada kegiatan
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /.bottom-grid -->

    </div><!-- /.content -->
</div><!-- /.main -->

<!-- ─── Chart.js ─── -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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

    // ─── CHART DEFAULTS ───────────────────────────────────────────
    Chart.defaults.font.family = "'Inter', -apple-system, sans-serif";
    Chart.defaults.font.size   = 12;
    Chart.defaults.color       = '#94a3b8';

    const gridColor  = 'rgba(226,232,240,.7)';
    const tickColor  = '#94a3b8';

    // ─── 1. BAR — KEGIATAN PER BULAN ─────────────────────────────
    const bulanLabels = <?= json_encode(array_column($perBulan, 'label')) ?>;
    const bulanData   = <?= json_encode(array_map('intval', array_column($perBulan, 'jumlah'))) ?>;

    new Chart(document.getElementById('chartKegiatan'), {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Kegiatan',
                data: bulanData,
                backgroundColor: 'rgba(37,99,235,.15)',
                borderColor:     '#2563eb',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
                hoverBackgroundColor: 'rgba(37,99,235,.28)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#cbd5e1',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} kegiatan`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: tickColor, maxRotation: 35 },
                    border: { display: false }
                },
                y: {
                    grid: { color: gridColor },
                    ticks: { color: tickColor, stepSize: 1, precision: 0 },
                    border: { display: false },
                    beginAtZero: true
                }
            }
        }
    });

    // ─── 2. DOUGHNUT — MEDIA PER TIPE ────────────────────────────
    const mediaTipeLabels = <?= json_encode(array_map('ucfirst', array_column($mediaTipe, 'tipe'))) ?>;
    const mediaTipeData   = <?= json_encode(array_map('intval', array_column($mediaTipe, 'jumlah'))) ?>;

    new Chart(document.getElementById('chartMedia'), {
        type: 'doughnut',
        data: {
            labels: mediaTipeLabels.length ? mediaTipeLabels : ['Belum ada data'],
            datasets: [{
                data: mediaTipeData.length ? mediaTipeData : [1],
                backgroundColor: mediaTipeData.length
                    ? ['#2563eb', '#06b6d4', '#7c3aed', '#f59e0b']
                    : ['#e2e8f0'],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 14,
                        usePointStyle: true,
                        pointStyleWidth: 8,
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#cbd5e1',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => ` ${ctx.label}: ${ctx.parsed} file`
                    }
                }
            }
        }
    });

    // ─── 3. LINE — DOKUMEN PER KEGIATAN ──────────────────────────
    const dokLabels = <?= json_encode(array_map(function($r){ return mb_strimwidth($r['judul'], 0, 20, '…'); }, $dokPerKegiatan)) ?>;
    const dokData   = <?= json_encode(array_map('intval', array_column($dokPerKegiatan, 'jumlah'))) ?>;

    new Chart(document.getElementById('chartDokumen'), {
        type: 'line',
        data: {
            labels: dokLabels,
            datasets: [{
                label: 'Dokumen',
                data: dokData,
                borderColor:     '#06b6d4',
                backgroundColor: 'rgba(6,182,212,.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointBorderColor:     '#06b6d4',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#cbd5e1',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} dokumen`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: tickColor, maxRotation: 30 },
                    border: { display: false }
                },
                y: {
                    grid: { color: gridColor },
                    ticks: { color: tickColor, stepSize: 1, precision: 0 },
                    border: { display: false },
                    beginAtZero: true
                }
            }
        }
    });
</script>
</body>
</html>