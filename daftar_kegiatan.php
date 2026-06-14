<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header('Location: dashboard.php');
    exit;
}
require_once 'includes/config.php';
$user = $_SESSION['user'];
$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// Ambil semua kegiatan yang belum didaftar oleh user ini
$stmt = $pdo->prepare("
    SELECT k.*,
           (SELECT COUNT(*) FROM pendaftaran WHERE kegiatan_id = k.id) AS jumlah_pendaftar
    FROM kegiatan k
    WHERE k.id NOT IN (SELECT kegiatan_id FROM pendaftaran WHERE user_id = ?)
    ORDER BY k.tanggal DESC
");
$stmt->execute([$user['id']]);
$kegiatan_tersedia = $stmt->fetchAll();

// Ambil kegiatan yang sudah didaftar
$stmt2 = $pdo->prepare("
    SELECT k.*, p.status, p.id AS pendaftaran_id
    FROM pendaftaran p
    JOIN kegiatan k ON p.kegiatan_id = k.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
");
$stmt2->execute([$user['id']]);
$kegiatan_terdaftar = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kegiatan — SIMAKA</title>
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
            --danger-text:    #b91c1c;
            --cyan:           #06b6d4;
            --cyan-light:     #ecfeff;
            --cyan-text:      #0e7490;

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
        .page-title { font-size: 20px; font-weight: 700; letter-spacing: -.4px; margin-bottom: 2px; }
        .page-subtitle { font-size: 13px; color: var(--text-secondary); }

        /* ─── GRID ───────────────────────────────────────────────── */
        .panel-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: start;
        }

        /* ─── PANEL CARD ─────────────────────────────────────────── */
        .panel {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .panel-header {
            padding: 16px 20px 14px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
        }
        .panel-title-wrap { display: flex; align-items: center; gap: 10px; }
        .panel-icon {
            width: 32px; height: 32px; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;
        }
        .panel-icon.blue   { background: var(--primary-light); color: var(--primary); }
        .panel-icon.green  { background: var(--success-light); color: var(--success-text); }
        .panel-title { font-size: 14px; font-weight: 700; }
        .panel-count {
            font-size: 11px; font-weight: 600; color: var(--text-muted);
            background: var(--surface-2); padding: 2px 8px; border-radius: var(--radius-full);
        }

        /* ─── TABLE ──────────────────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead tr { border-bottom: 1px solid var(--border); }
        .data-table thead th {
            padding: 9px 16px; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .06em;
            color: var(--text-muted); background: var(--surface-2);
            text-align: left; white-space: nowrap;
        }
        .data-table tbody tr { border-bottom: 1px solid var(--border); transition: background var(--transition); }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover td { background: var(--primary-light); }
        .data-table tbody td {
            padding: 12px 16px; font-size: 13.5px;
            color: var(--text-primary); vertical-align: middle;
        }

        /* ─── EMPTY STATE ────────────────────────────────────────── */
        .empty-state {
            padding: 40px 20px; text-align: center;
            display: flex; flex-direction: column; align-items: center; gap: 8px;
        }
        .empty-icon-wrap {
            width: 48px; height: 48px; border-radius: var(--radius-md);
            background: var(--surface-2);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: var(--text-muted); margin-bottom: 4px;
        }
        .empty-title { font-size: 14px; font-weight: 600; color: var(--text-primary); }
        .empty-sub   { font-size: 12.5px; color: var(--text-secondary); }

        /* ─── BUTTONS ────────────────────────────────────────────── */
        .btn-register {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 13px; border-radius: var(--radius-sm); font-size: 12px;
            font-weight: 600; font-family: inherit; cursor: pointer; border: none;
            background: var(--primary); color: #fff;
            transition: all var(--transition); white-space: nowrap;
        }
        .btn-register:hover { background: var(--primary-hover); box-shadow: 0 4px 10px var(--primary-ring); transform: translateY(-1px); }
        .btn-register:active { transform: translateY(0); }
        .btn-register i { font-size: 11px; }

        /* ─── BADGES ─────────────────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: var(--radius-full);
            font-size: 11.5px; font-weight: 600;
        }
        .badge i { font-size: 9px; }
        .badge-selesai  { background: var(--success-light); color: var(--success-text); }
        .badge-aktif    { background: var(--primary-light); color: var(--primary); }
        .badge-pending  { background: var(--warning-light); color: var(--warning-text); }
        .badge-terdaftar{ background: var(--cyan-light);    color: var(--cyan-text); }

        /* ─── PARTICIPANT COUNT ───────────────────────────────────── */
        .participant-count {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 12.5px; color: var(--text-secondary);
        }
        .participant-count i { font-size: 11px; color: var(--text-muted); }

        /* Date chip */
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
        @media (max-width: 1024px) {
            .panel-grid { grid-template-columns: 1fr; }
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
        <a href="daftar_kegiatan.php" class="nav-item active"><i class="fa-solid fa-calendar-plus"></i> Pendaftaran</a>
        <a href="tugas.php" class="nav-item"><i class="fa-solid fa-upload"></i> Upload Tugas</a>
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
                <span class="breadcrumb-current">Pendaftaran Kegiatan</span>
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
            <div class="page-title">Pendaftaran Kegiatan</div>
            <div class="page-subtitle">Daftar ke kegiatan yang tersedia atau pantau status pendaftaranmu</div>
        </div>

        <!-- Two-panel grid -->
        <div class="panel-grid">

            <!-- Panel 1: Kegiatan Tersedia -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title-wrap">
                        <div class="panel-icon blue"><i class="fa-solid fa-calendar-plus"></i></div>
                        <span class="panel-title">Kegiatan Tersedia</span>
                    </div>
                    <span class="panel-count"><?= count($kegiatan_tersedia) ?> kegiatan</span>
                </div>

                <?php if (count($kegiatan_tersedia) > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Peserta</th>
                                <th style="width:90px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kegiatan_tersedia as $k): ?>
                            <tr>
                                <td style="font-weight:500; max-width:160px;">
                                    <?= htmlspecialchars($k['judul']) ?>
                                </td>
                                <td>
                                    <div class="date-chip">
                                        <i class="fa-regular fa-calendar"></i>
                                        <?= date('d M Y', strtotime($k['tanggal'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="participant-count">
                                        <i class="fa-solid fa-users"></i>
                                        <?= $k['jumlah_pendaftar'] ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="proses_daftar.php?daftar=<?= $k['id'] ?>" class="btn-register">
                                        <i class="fa-solid fa-plus"></i> Daftar
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon-wrap"><i class="fa-solid fa-calendar-xmark"></i></div>
                    <div class="empty-title">Tidak ada kegiatan tersedia</div>
                    <div class="empty-sub">Kamu sudah mendaftar ke semua kegiatan yang ada.</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Panel 2: Kegiatan Saya -->
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title-wrap">
                        <div class="panel-icon green"><i class="fa-solid fa-circle-check"></i></div>
                        <span class="panel-title">Kegiatan Saya</span>
                    </div>
                    <span class="panel-count"><?= count($kegiatan_terdaftar) ?> terdaftar</span>
                </div>

                <?php if (count($kegiatan_terdaftar) > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kegiatan_terdaftar as $k):
                                $status = strtolower($k['status']);
                                if ($status === 'selesai')        $badgeClass = 'badge-selesai';
                                elseif ($status === 'aktif')      $badgeClass = 'badge-aktif';
                                elseif ($status === 'terdaftar')  $badgeClass = 'badge-terdaftar';
                                else                              $badgeClass = 'badge-pending';

                                $badgeIcon = match($status) {
                                    'selesai'    => 'fa-circle-check',
                                    'aktif'      => 'fa-bolt',
                                    'terdaftar'  => 'fa-circle-dot',
                                    default      => 'fa-clock',
                                };
                            ?>
                            <tr>
                                <td style="font-weight:500; max-width:160px;">
                                    <?= htmlspecialchars($k['judul']) ?>
                                </td>
                                <td>
                                    <div class="date-chip">
                                        <i class="fa-regular fa-calendar"></i>
                                        <?= date('d M Y', strtotime($k['tanggal'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <i class="fa-solid <?= $badgeIcon ?>"></i>
                                        <?= ucfirst($status) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon-wrap"><i class="fa-solid fa-inbox"></i></div>
                    <div class="empty-title">Belum ada pendaftaran</div>
                    <div class="empty-sub">Daftar ke kegiatan dari panel sebelah kiri.</div>
                </div>
                <?php endif; ?>
            </div>

        </div><!-- /.panel-grid -->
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