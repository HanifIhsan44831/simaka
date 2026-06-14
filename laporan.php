<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: index.php'); exit; }
require_once 'includes/config.php';
$user = $_SESSION['user'];
$totalKegiatan = $pdo->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn();
$totalDokumen = $pdo->query("SELECT COUNT(*) FROM dokumen_kegiatan")->fetchColumn();
$totalTTD = $pdo->query("SELECT COUNT(*) FROM kegiatan WHERE ttd_path IS NOT NULL")->fetchColumn();
$totalMedia = $pdo->query("SELECT COUNT(*) FROM media")->fetchColumn();
$perBulan = $pdo->query("SELECT DATE_FORMAT(tanggal,'%Y-%m') bulan, COUNT(*) jumlah FROM kegiatan GROUP BY bulan ORDER BY bulan DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan — SIMAKA</title>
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
            margin-bottom: 24px; gap: 16px; flex-wrap: wrap;
        }
        .page-title   { font-size: 20px; font-weight: 700; color: var(--text-primary); letter-spacing: -.4px; margin-bottom: 2px; }
        .page-subtitle{ font-size: 13px; color: var(--text-secondary); }
        .page-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        /* ─── BUTTONS ────────────────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 16px; border-radius: var(--radius-md); font-size: 13.5px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            transition: all var(--transition); white-space: nowrap; text-decoration: none;
        }
        .btn i { font-size: 13px; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); box-shadow: 0 4px 12px var(--primary-ring); transform: translateY(-1px); }
        .btn-primary:active { transform: translateY(0); }
        .btn-outline {
            background: var(--surface); color: var(--text-secondary);
            border: 1px solid var(--border);
        }
        .btn-outline:hover { background: var(--surface-2); color: var(--text-primary); border-color: var(--border-focus); }
        .btn-success {
            background: var(--success-light); color: var(--success-text);
            border: 1px solid #bbf7d0;
        }
        .btn-success:hover { background: var(--success); color: #fff; border-color: var(--success); }

        /* ─── STAT CARDS ─────────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px; margin-bottom: 28px;
        }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px;
            display: flex; flex-direction: column; gap: 12px;
            transition: all var(--transition); box-shadow: var(--shadow-sm);
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: var(--border-focus); }
        .stat-icon {
            width: 40px; height: 40px; border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }
        .stat-icon-blue   { background: var(--primary-light); color: var(--primary); }
        .stat-icon-cyan   { background: var(--cyan-light);    color: var(--cyan-text); }
        .stat-icon-violet { background: var(--violet-light);  color: var(--violet-text); }
        .stat-icon-amber  { background: var(--amber-light);   color: var(--amber-text); }
        .stat-value { font-size: 30px; font-weight: 700; color: var(--text-primary); letter-spacing: -.5px; line-height: 1; }
        .stat-label { font-size: 12.5px; color: var(--text-secondary); font-weight: 500; }

        /* ─── SECTION HEADER ─────────────────────────────────────── */
        .section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px;
        }
        .section-title   { font-size: 15px; font-weight: 700; color: var(--text-primary); letter-spacing: -.2px; }
        .section-subtitle{ font-size: 12px; color: var(--text-secondary); margin-top: 1px; }

        /* ─── TABLE CARD ─────────────────────────────────────────── */
        .table-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm);
        }
        table { width: 100%; border-collapse: collapse; }
        thead tr { border-bottom: 1px solid var(--border); }
        thead th {
            background: var(--surface-2); color: var(--text-muted);
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .06em;
            padding: 10px 20px; white-space: nowrap; text-align: left;
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background var(--transition); }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover td { background: var(--primary-light); }
        tbody td { padding: 13px 20px; font-size: 13.5px; color: var(--text-primary); vertical-align: middle; }

        /* ─── BAR CHART ──────────────────────────────────────────── */
        .bar-col { display: flex; align-items: center; gap: 12px; }
        .bar-wrap { flex: 1; height: 6px; background: var(--surface-2); border-radius: var(--radius-full); overflow: hidden; }
        .bar-fill { height: 100%; background: var(--primary); border-radius: var(--radius-full); transition: width 0.8s cubic-bezier(.16,1,.3,1); }
        .bar-count { min-width: 28px; text-align: right; font-size: 13px; font-weight: 600; color: var(--text-primary); }

        /* ─── BADGE ──────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600;
        }
        .badge-blue   { background: var(--primary-light); color: var(--primary); }
        .badge-cyan   { background: var(--cyan-light);    color: var(--cyan-text); }
        .badge-violet { background: var(--violet-light);  color: var(--violet-text); }
        .badge-amber  { background: var(--amber-light);   color: var(--amber-text); }

        /* ─── ANIMATE IN ─────────────────────────────────────────── */
        .animate-in { animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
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
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 420px) {
            .stats-grid { grid-template-columns: 1fr; }
            .page-actions { width: 100%; }
            .page-actions .btn { flex: 1; justify-content: center; }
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
        <a href="laporan.php" class="nav-item active"><i class="fa-solid fa-chart-bar"></i> Laporan</a>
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
                <span class="breadcrumb-current">Laporan</span>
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
                <div class="page-title">Laporan & Ringkasan</div>
                <div class="page-subtitle">Statistik keseluruhan data sistem SIMAKA</div>
            </div>
            <div class="page-actions">
                <a href="export_pdf.php" target="_blank" class="btn btn-outline">
                    <i class="fa-solid fa-file-pdf" style="color:#ef4444;"></i> Export PDF
                </a>
                <a href="export_excel.php" class="btn btn-success">
                    <i class="fa-solid fa-file-csv"></i> Export CSV
                </a>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-blue"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                    <div class="stat-value"><?= $totalKegiatan ?></div>
                    <div class="stat-label">Total Kegiatan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-cyan"><i class="fa-solid fa-file-lines"></i></div>
                <div>
                    <div class="stat-value"><?= $totalDokumen ?></div>
                    <div class="stat-label">Total Dokumen</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-violet"><i class="fa-solid fa-signature"></i></div>
                <div>
                    <div class="stat-value"><?= $totalTTD ?></div>
                    <div class="stat-label">Tanda Tangan Digital</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-amber"><i class="fa-solid fa-photo-film"></i></div>
                <div>
                    <div class="stat-value"><?= $totalMedia ?></div>
                    <div class="stat-label">Total Media</div>
                </div>
            </div>
        </div>

        <!-- Per Bulan -->
        <?php
        $maxJumlah = 0;
        foreach ($perBulan as $b) { if ($b['jumlah'] > $maxJumlah) $maxJumlah = $b['jumlah']; }
        ?>
        <div class="section-header">
            <div>
                <div class="section-title">Kegiatan per Bulan</div>
                <div class="section-subtitle">6 bulan terakhir</div>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Kegiatan</th>
                        <th style="width:220px;">Distribusi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($perBulan as $i => $b):
                        $pct = $maxJumlah > 0 ? round(($b['jumlah'] / $maxJumlah) * 100) : 0;
                        $badgeClass = ['badge-blue','badge-cyan','badge-violet','badge-amber','badge-blue','badge-cyan'][$i % 6];
                    ?>
                    <tr>
                        <td style="font-weight:500;"><?= date('F Y', strtotime($b['bulan'].'-01')) ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $b['jumlah'] ?> kegiatan</span></td>
                        <td>
                            <div class="bar-col">
                                <div class="bar-wrap">
                                    <div class="bar-fill" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span class="bar-count"><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($perBulan)): ?>
                    <tr>
                        <td colspan="3" style="text-align:center; padding:48px 20px; color:var(--text-muted);">
                            <i class="fa-solid fa-chart-bar" style="font-size:24px; display:block; margin-bottom:10px; opacity:.35;"></i>
                            Belum ada data kegiatan
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div><!-- /.content -->
</div><!-- /.main -->

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('visible');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('visible');
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
</script>
</body>
</html>