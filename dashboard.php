<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once 'includes/config.php';
$user = $_SESSION['user'];

// Statistik
$totalKegiatan = $pdo->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn();
$totalDokumen = $pdo->query("SELECT COUNT(*) FROM dokumen_kegiatan")->fetchColumn();
$totalTTD = $pdo->query("SELECT COUNT(*) FROM kegiatan WHERE ttd_path IS NOT NULL")->fetchColumn();
$totalMedia = $pdo->query("SELECT COUNT(*) FROM media")->fetchColumn();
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
            --violet:         #7c3aed;
            --amber:          #f59e0b;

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

        /* ─── RESET & BASE ───────────────────────────────────────── */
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
            position: relative;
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
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--cyan) 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px var(--primary-ring);
        }
        .logo-text {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.4px;
        }
        .logo-badge {
            font-size: 10px;
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-light);
            padding: 2px 6px;
            border-radius: var(--radius-full);
            letter-spacing: .2px;
        }

        .sidebar-section {
            padding: 16px 12px 4px;
        }
        .sidebar-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 8px;
            margin-bottom: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            font-size: 13.5px;
            font-weight: 500;
            transition: all var(--transition);
            margin-bottom: 1px;
            position: relative;
        }
        .nav-item i {
            width: 18px;
            font-size: 14px;
            text-align: center;
            flex-shrink: 0;
            transition: color var(--transition);
        }
        .nav-item:hover {
            background: var(--surface-2);
            color: var(--text-primary);
        }
        .nav-item.active {
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 600;
        }
        .nav-item.active i {
            color: var(--primary);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .status-dot {
            width: 6px;
            height: 6px;
            background: var(--success);
            border-radius: 50%;
            flex-shrink: 0;
            box-shadow: 0 0 0 2px rgba(34,197,94,.2);
        }
        .status-text {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* ─── MAIN ───────────────────────────────────────────────── */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        /* ─── TOPBAR ─────────────────────────────────────────────── */
        .topbar {
            height: 60px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            flex-shrink: 0;
            gap: 16px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            transition: background var(--transition);
        }
        .hamburger:hover { background: var(--surface-2); }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }
        .breadcrumb-link {
            color: var(--text-muted);
            transition: color var(--transition);
        }
        .breadcrumb-link:hover { color: var(--text-primary); }
        .breadcrumb-sep {
            color: var(--border);
            font-size: 12px;
        }
        .breadcrumb-current {
            color: var(--text-primary);
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 6px;
            border: 1px solid var(--border);
            border-radius: var(--radius-full);
            background: var(--surface);
            transition: all var(--transition);
            cursor: default;
        }
        .user-pill:hover {
            border-color: var(--border-focus);
            box-shadow: var(--shadow-sm);
        }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }
        .user-info-text { line-height: 1.2; }
        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }
        .user-role {
            font-size: 10px;
            color: var(--text-muted);
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: transparent;
            border: 1px solid var(--border);
            padding: 8px 14px;
            border-radius: var(--radius-md);
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: all var(--transition);
        }
        .btn-logout:hover {
            background: var(--danger-light);
            border-color: #fca5a5;
            color: var(--danger);
        }
        .btn-logout i { font-size: 13px; }

        /* ─── CONTENT AREA ───────────────────────────────────────── */
        .content {
            flex: 1;
            padding: 28px 32px;
            overflow-y: auto;
            background: var(--background);
        }

        /* ─── PAGE HEADER ────────────────────────────────────────── */
        .page-header {
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.4px;
            margin-bottom: 2px;
        }
        .page-header p {
            font-size: 13px;
            color: var(--text-secondary);
        }

        /* ─── WELCOME CARD ───────────────────────────────────────── */
        .welcome-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px 28px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        .welcome-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--primary-light) 0%, transparent 60%);
            pointer-events: none;
        }
        .welcome-card::after {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(37,99,235,.06) 0%, transparent 70%);
            pointer-events: none;
        }
        .welcome-body { position: relative; z-index: 1; }
        .welcome-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-light);
            padding: 3px 10px;
            border-radius: var(--radius-full);
            margin-bottom: 10px;
            letter-spacing: .03em;
            text-transform: uppercase;
        }
        .welcome-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.3px;
            margin-bottom: 5px;
        }
        .welcome-sub {
            font-size: 13.5px;
            color: var(--text-secondary);
        }
        .welcome-illustration {
            position: relative; z-index: 1;
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 26px;
            flex-shrink: 0;
            box-shadow: 0 8px 24px rgba(37,99,235,.25);
        }

        /* ─── STATS GRID ─────────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            transition: all var(--transition);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--border-focus);
        }

        .stat-icon-wrap {
            width: 40px; height: 40px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 16px;
        }
        .stat-icon-wrap.blue   { background: var(--primary-light);   color: var(--primary); }
        .stat-icon-wrap.green  { background: var(--success-light);    color: var(--success); }
        .stat-icon-wrap.amber  { background: var(--warning-light);    color: var(--warning); }
        .stat-icon-wrap.violet { background: #f5f3ff;                 color: var(--violet); }

        .stat-value {
            font-size: 30px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.6px;
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-label {
            font-size: 12.5px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; right: 0;
            width: 70px; height: 70px;
            border-radius: 50%;
            opacity: .04;
            transform: translate(20px, 20px);
        }
        .stat-card:nth-child(1)::after { background: var(--primary);  opacity: .06; }
        .stat-card:nth-child(2)::after { background: var(--success);  opacity: .06; }
        .stat-card:nth-child(3)::after { background: var(--warning);  opacity: .06; }
        .stat-card:nth-child(4)::after { background: var(--violet);   opacity: .06; }

        /* ─── ENTRY ANIMATION ────────────────────────────────────── */
        .animate-in {
            animation: fadeUp .45s cubic-bezier(.16,1,.3,1) both;
        }
        .animate-in .stat-card:nth-child(1) { animation: fadeUp .4s .05s cubic-bezier(.16,1,.3,1) both; }
        .animate-in .stat-card:nth-child(2) { animation: fadeUp .4s .10s cubic-bezier(.16,1,.3,1) both; }
        .animate-in .stat-card:nth-child(3) { animation: fadeUp .4s .15s cubic-bezier(.16,1,.3,1) both; }
        .animate-in .stat-card:nth-child(4) { animation: fadeUp .4s .20s cubic-bezier(.16,1,.3,1) both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── MOBILE OVERLAY ─────────────────────────────────────── */
        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,.4);
            z-index: 30;
            backdrop-filter: blur(2px);
        }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0; left: 0; bottom: 0;
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
                box-shadow: var(--shadow-xl);
            }
            .overlay.visible { display: block; }
            .hamburger { display: flex; }
            .content { padding: 20px 16px; }
            .topbar { padding: 0 16px; }
            .user-info-text { display: none; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .welcome-illustration { display: none; }
            .welcome-card { padding: 20px; }
        }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }
    </style>
</head>
<body>

<!-- Mobile overlay -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ─── SIDEBAR ─── -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-mark"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            <div class="logo-text">SIMAKA</div>
        </div>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="dashboard.php" class="nav-item active">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a href="kegiatan.php" class="nav-item">
            <i class="fa-solid fa-calendar-days"></i> Kegiatan
        </a>
        <a href="dokumen.php" class="nav-item">
            <i class="fa-solid fa-file-lines"></i> Dokumen
        </a>
        <a href="ttd.php" class="nav-item">
            <i class="fa-solid fa-signature"></i> TTD Digital
        </a>
        <a href="laporan.php" class="nav-item">
            <i class="fa-solid fa-chart-bar"></i> Laporan
        </a>
        <a href="media.php" class="nav-item">
            <i class="fa-solid fa-photo-film"></i> Media
        </a>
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
                <span class="breadcrumb-sep"><i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></span>
                <span class="breadcrumb-current">Dashboard</span>
            </nav>
        </div>

        <div class="topbar-right">
            <div class="user-pill">
                <div class="user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                <div class="user-info-text">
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
    <div class="content">
        <div class="animate-in">

            <!-- Welcome Card -->
            <div class="welcome-card">
                <div class="welcome-body">
                    <div class="welcome-eyebrow">
                        <i class="fa-solid fa-sparkles" style="font-size:9px;"></i>
                        Selamat Datang Kembali
                    </div>
                    <div class="welcome-title"><?= htmlspecialchars($user['nama']) ?></div>
                    <p class="welcome-sub">Kelola seluruh kegiatan dan dokumen dalam satu platform.</p>
                </div>
                <div class="welcome-illustration">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon-wrap blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="stat-value"><?= $totalKegiatan ?></div>
                    <div class="stat-label">Kegiatan Aktif</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-wrap green">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div class="stat-value"><?= $totalDokumen ?></div>
                    <div class="stat-label">Total Dokumen</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-wrap amber">
                        <i class="fa-solid fa-signature"></i>
                    </div>
                    <div class="stat-value"><?= $totalTTD ?></div>
                    <div class="stat-label">Tanda Tangan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon-wrap violet">
                        <i class="fa-solid fa-photo-film"></i>
                    </div>
                    <div class="stat-value"><?= $totalMedia ?></div>
                    <div class="stat-label">File Media</div>
                </div>
            </div>

        </div><!-- /.animate-in -->
    </div><!-- /.content -->
</div><!-- /.main -->

<script>
    // Sidebar toggle (mobile)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('visible');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('visible');
    }
    // Close sidebar on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSidebar();
    });
</script>
</body>
</html>