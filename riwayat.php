<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header('Location: dashboard.php');
    exit;
}
require_once 'includes/config.php';
$user = $_SESSION['user'];

// Ambil semua pendaftaran user
$stmt = $pdo->prepare("
    SELECT k.judul, k.tanggal, p.status, p.created_at AS tgl_daftar
    FROM pendaftaran p
    JOIN kegiatan k ON p.kegiatan_id = k.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$user['id']]);
$riwayat = $stmt->fetchAll();

// Hitung statistik ringkasan
$total    = count($riwayat);
$selesai  = count(array_filter($riwayat, fn($r) => strtolower($r['status']) === 'selesai'));
$aktif    = count(array_filter($riwayat, fn($r) => strtolower($r['status']) === 'aktif'));
$lainnya  = $total - $selesai - $aktif;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Partisipasi — SIMAKA</title>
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

            --shadow-sm:  0 1px 2px rgba(0,0,0,.05);
            --shadow-md:  0 4px 12px rgba(0,0,0,.08);
            --shadow-xl:  0 24px 56px rgba(0,0,0,.14);

            --radius-sm:   8px;
            --radius-md:   12px;
            --radius-lg:   16px;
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

        /* ─── PAGE HEADER ────────────────────────────────────────── */
        .page-header { margin-bottom: 24px; }
        .page-title   { font-size: 20px; font-weight: 700; letter-spacing: -.4px; margin-bottom: 2px; }
        .page-subtitle{ font-size: 13px; color: var(--text-secondary); }

        /* ─── SUMMARY CARDS ──────────────────────────────────────── */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .summary-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 16px 18px;
            display: flex; align-items: center; gap: 14px;
            transition: all var(--transition);
        }
        .summary-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: var(--border-focus); }
        .summary-icon {
            width: 40px; height: 40px; border-radius: var(--radius-md); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 16px;
        }
        .summary-icon.all    { background: var(--surface-2);     color: var(--text-secondary); }
        .summary-icon.done   { background: var(--success-light);  color: var(--success-text); }
        .summary-icon.active { background: var(--primary-light);  color: var(--primary); }
        .summary-icon.other  { background: var(--warning-light);  color: var(--warning-text); }
        .summary-value { font-size: 26px; font-weight: 700; letter-spacing: -.5px; line-height: 1; }
        .summary-label { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }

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
        .table-card-title {
            display: flex; align-items: center; gap: 10px;
            font-size: 14px; font-weight: 700;
        }
        .table-card-icon {
            width: 30px; height: 30px; border-radius: var(--radius-sm);
            background: var(--violet-light); color: var(--violet-text);
            display: flex; align-items: center; justify-content: center; font-size: 13px;
        }
        .table-search-wrap { position: relative; }
        .table-search-wrap i {
            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 12px; pointer-events: none;
        }
        .table-search-input {
            padding: 8px 12px 8px 32px; border: 1px solid var(--border);
            border-radius: var(--radius-md); background: var(--surface-2);
            font-size: 13px; font-family: inherit; color: var(--text-primary);
            outline: none; transition: all var(--transition); width: 200px;
        }
        .table-search-input:focus {
            border-color: var(--border-focus); background: var(--surface);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }
        .table-search-input::placeholder { color: var(--text-muted); }

        /* ─── DATA TABLE ─────────────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead tr { border-bottom: 1px solid var(--border); }
        .data-table thead th {
            padding: 9px 16px; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .06em;
            color: var(--text-muted); background: var(--surface-2);
            text-align: left; white-space: nowrap; user-select: none;
        }
        .data-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background var(--transition);
        }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover td { background: var(--primary-light); }
        .data-table tbody td {
            padding: 13px 16px; font-size: 13.5px;
            color: var(--text-primary); vertical-align: middle;
        }

        /* ─── KEGIATAN CELL ──────────────────────────────────────── */
        .kegiatan-cell { display: flex; align-items: center; gap: 10px; }
        .kegiatan-dot {
            width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
        }
        .kegiatan-dot.selesai   { background: var(--success); }
        .kegiatan-dot.aktif     { background: var(--primary); }
        .kegiatan-dot.terdaftar { background: var(--cyan); }
        .kegiatan-dot.other     { background: var(--warning); }
        .kegiatan-name { font-weight: 500; }

        /* ─── BADGES ─────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600;
        }
        .badge i { font-size: 9px; }
        .badge-selesai   { background: var(--success-light); color: var(--success-text); }
        .badge-aktif     { background: var(--primary-light); color: var(--primary); }
        .badge-terdaftar { background: var(--cyan-light);    color: var(--cyan-text); }
        .badge-pending   { background: var(--warning-light); color: var(--warning-text); }

        /* ─── DATE CHIP ──────────────────────────────────────────── */
        .date-chip {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12.5px; color: var(--text-secondary);
        }
        .date-chip i { font-size: 11px; color: var(--text-muted); }

        /* ─── TABLE FOOTER ───────────────────────────────────────── */
        .table-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 20px; border-top: 1px solid var(--border);
            flex-wrap: wrap; gap: 8px;
        }
        .table-info-text { font-size: 12px; color: var(--text-muted); }

        /* ─── EMPTY STATE ────────────────────────────────────────── */
        .empty-state {
            padding: 64px 20px; text-align: center;
            display: flex; flex-direction: column; align-items: center; gap: 8px;
        }
        .empty-icon-wrap {
            width: 64px; height: 64px; border-radius: var(--radius-lg);
            background: var(--surface-2);
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; color: var(--text-muted); margin-bottom: 8px;
        }
        .empty-title { font-size: 16px; font-weight: 600; }
        .empty-sub   { font-size: 13px; color: var(--text-secondary); }
        .empty-action {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 8px; padding: 9px 16px;
            background: var(--primary); color: #fff;
            border-radius: var(--radius-md); font-size: 13px; font-weight: 600;
            transition: all var(--transition);
        }
        .empty-action:hover { background: var(--primary-hover); }

        /* ─── MOBILE OVERLAY ─────────────────────────────────────── */
        .overlay { display: none; position: fixed; inset:0; background: rgba(15,23,42,.4); z-index:30; backdrop-filter: blur(2px); }
        .overlay.visible { display: block; }

        /* ─── SCROLLBAR ──────────────────────────────────────────── */
        .content::-webkit-scrollbar { width: 5px; }
        .content::-webkit-scrollbar-track { background: transparent; }
        .content::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .content::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ─── RESPONSIVE ─────────────────────────────────────────── */
        @media (max-width: 900px) {
            .summary-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { position: fixed; top:0; left:0; bottom:0; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: var(--shadow-xl); }
            .hamburger { display: flex; }
            .content { padding: 20px 16px; }
            .topbar { padding: 0 16px; }
            .user-name, .user-role { display: none; }
            .table-search-input { width: 160px; }
        }
        @media (max-width: 480px) {
            .summary-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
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
        <div class="sidebar-section-label">Menu Mahasiswa</div>
        <a href="dashboard.php"       class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="daftar_kegiatan.php" class="nav-item"><i class="fa-solid fa-calendar-plus"></i> Pendaftaran</a>
        <a href="tugas.php"           class="nav-item"><i class="fa-solid fa-upload"></i> Upload Tugas</a>
        <a href="riwayat.php"         class="nav-item active"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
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
                <span class="breadcrumb-current">Riwayat Partisipasi</span>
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

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">Riwayat Partisipasi</div>
            <div class="page-subtitle">Rekap seluruh kegiatan yang pernah kamu ikuti</div>
        </div>

        <?php if ($total > 0): ?>

        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon all"><i class="fa-solid fa-layer-group"></i></div>
                <div>
                    <div class="summary-value"><?= $total ?></div>
                    <div class="summary-label">Total Kegiatan</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon done"><i class="fa-solid fa-circle-check"></i></div>
                <div>
                    <div class="summary-value"><?= $selesai ?></div>
                    <div class="summary-label">Selesai</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon active"><i class="fa-solid fa-bolt"></i></div>
                <div>
                    <div class="summary-value"><?= $aktif ?></div>
                    <div class="summary-label">Aktif</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon other"><i class="fa-solid fa-clock"></i></div>
                <div>
                    <div class="summary-value"><?= $lainnya ?></div>
                    <div class="summary-label">Lainnya</div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">
                    <div class="table-card-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    Semua Riwayat
                </div>
                <div class="table-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="table-search-input" id="searchInput" placeholder="Cari kegiatan…">
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table" id="riwayatTable">
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal Kegiatan</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php foreach ($riwayat as $r):
                            $status = strtolower($r['status']);
                            if ($status === 'selesai')        { $bdg = 'badge-selesai';   $ico = 'fa-circle-check'; $dot = 'selesai'; }
                            elseif ($status === 'aktif')      { $bdg = 'badge-aktif';     $ico = 'fa-bolt';         $dot = 'aktif'; }
                            elseif ($status === 'terdaftar')  { $bdg = 'badge-terdaftar'; $ico = 'fa-circle-dot';   $dot = 'terdaftar'; }
                            else                              { $bdg = 'badge-pending';   $ico = 'fa-clock';        $dot = 'other'; }
                        ?>
                        <tr>
                            <td>
                                <div class="kegiatan-cell">
                                    <span class="kegiatan-dot <?= $dot ?>"></span>
                                    <span class="kegiatan-name"><?= htmlspecialchars($r['judul']) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="date-chip">
                                    <i class="fa-regular fa-calendar"></i>
                                    <?= date('d M Y', strtotime($r['tanggal'])) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $bdg ?>">
                                    <i class="fa-solid <?= $ico ?>"></i>
                                    <?= ucfirst($status) ?>
                                </span>
                            </td>
                            <td>
                                <div class="date-chip">
                                    <i class="fa-regular fa-clock"></i>
                                    <?= date('d M Y H:i', strtotime($r['tgl_daftar'])) ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info-text" id="tableInfo">
                    Menampilkan <?= $total ?> dari <?= $total ?> entri
                </div>
            </div>
        </div>

        <?php else: ?>

        <!-- Empty State -->
        <div class="table-card">
            <div class="empty-state">
                <div class="empty-icon-wrap"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div class="empty-title">Belum ada riwayat partisipasi</div>
                <div class="empty-sub">Kamu belum pernah mendaftar ke kegiatan manapun.</div>
                <a href="daftar_kegiatan.php" class="empty-action">
                    <i class="fa-solid fa-calendar-plus"></i> Lihat Kegiatan
                </a>
            </div>
        </div>

        <?php endif; ?>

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

    // ─── CLIENT-SIDE SEARCH ───────────────────────────────────────
    const searchInput = document.getElementById('searchInput');
    const tableInfo   = document.getElementById('tableInfo');
    const total       = <?= $total ?>;

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#tableBody tr');
            let visible = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const show = !q || text.includes(q);
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (tableInfo) {
                tableInfo.textContent = q
                    ? `Menampilkan ${visible} dari ${total} entri`
                    : `Menampilkan ${total} dari ${total} entri`;
            }
        });
    }
</script>
</body>
</html>