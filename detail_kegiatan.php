<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
require_once 'includes/config.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM kegiatan WHERE id = ?");
$stmt->execute([$id]);
$kegiatan = $stmt->fetch();

if (!$kegiatan) {
    die("Kegiatan tidak ditemukan.");
}

$user = $_SESSION['user'];

// Ambil dokumen
$stmtDok = $pdo->prepare("SELECT * FROM dokumen_kegiatan WHERE kegiatan_id = ?");
$stmtDok->execute([$id]);
$dokumen = $stmtDok->fetchAll();

// Ambil media terkait? Tidak ada relasi langsung, bisa ditambahkan nanti.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kegiatan — SIMAKA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg-0: #040B17; --bg-1: #07111F; --bg-2: #0C1A2E; --bg-3: #102240;
            --b5: #3B82F6; --b6: #2563EB; --c5: #06B6D4; --g5: #22C55E;
            --t1: #F8FAFC; --t2: #CBD5E1; --t4: #64748B; --t6: #334155;
            --soft: rgba(148,163,184,.06); --mid: rgba(148,163,184,.12);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Inter', sans-serif; background:var(--bg-0); color:var(--t1); display:flex; height:100vh; overflow:hidden; }

        .sidebar { width:260px; background:var(--bg-1); border-right:1px solid var(--mid); display:flex; flex-direction:column; padding:24px 0; flex-shrink:0; }
        .sidebar-logo { display:flex; align-items:center; gap:12px; padding:0 24px 24px; border-bottom:1px solid var(--mid); margin-bottom:24px; }
        .logo-mark { width:38px; height:38px; background:linear-gradient(135deg, var(--b6), var(--c5)); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:17px; color:#fff; }
        .logo-text { font-family:'Plus Jakarta Sans', sans-serif; font-weight:700; font-size:17px; letter-spacing:-.2px; color:var(--t1); }
        .sidebar-nav { flex:1; padding:0 12px; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:11px 14px; border-radius:10px; color:var(--t4); font-size:13.5px; font-weight:500; cursor:pointer; transition:all .18s; margin-bottom:4px; text-decoration:none; }
        .nav-item i { width:20px; font-size:15px; text-align:center; }
        .nav-item:hover { background:var(--soft); color:var(--t1); }
        .nav-item.active { background:rgba(37,99,235,.22); color:var(--b5); font-weight:600; }
        .sidebar-footer { padding:16px 24px 0; border-top:1px solid var(--mid); margin-top:auto; font-size:11px; color:var(--t6); }

        .main { flex:1; display:flex; flex-direction:column; overflow:hidden; }
        .topbar { height:60px; background:var(--bg-1); border-bottom:1px solid var(--mid); display:flex; align-items:center; justify-content:space-between; padding:0 28px; flex-shrink:0; }
        .breadcrumb { font-size:13px; color:var(--t4); }
        .user-menu { display:flex; align-items:center; gap:12px; }
        .user-avatar { width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg, var(--b6), var(--c5)); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; color:#fff; }
        .btn-logout { background:transparent; border:1px solid var(--mid); padding:8px 14px; border-radius:8px; color:var(--t4); font-size:12.5px; cursor:pointer; transition:all .2s; display:flex; align-items:center; gap:6px; }

        .content { flex:1; padding:28px; overflow-y:auto; background:var(--bg-0); }
        .detail-header { margin-bottom:32px; }
        .detail-header h2 { font-family:'Plus Jakarta Sans', sans-serif; font-size:26px; font-weight:700; color:var(--t1); margin-bottom:8px; }
        .detail-meta { display:flex; gap:24px; color:var(--t4); font-size:13px; margin-top:8px; }
        .detail-meta i { width:16px; color:var(--c5); }
        .card { background:var(--bg-1); border:1px solid var(--soft); border-radius:12px; padding:20px; margin-bottom:20px; }
        .card-title { font-size:15px; font-weight:600; color:var(--t1); margin-bottom:12px; display:flex; align-items:center; gap:8px; }
        .card-title i { color:var(--b5); }

        .doc-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap:12px; }
        .doc-item { background:var(--bg-2); border-radius:8px; padding:12px; text-align:center; cursor:pointer; transition:all .2s; border:1px solid transparent; }
        .doc-item:hover { border-color:var(--b6); }
        .doc-item i { font-size:28px; color:var(--t4); margin-bottom:8px; }
        .doc-item .doc-name { font-size:12px; color:var(--t2); word-break:break-all; }

        .ttd-preview { max-width:300px; border:1px solid var(--mid); border-radius:8px; }

        .btn-back { display:inline-flex; align-items:center; gap:6px; background:var(--bg-2); border:1px solid var(--mid); color:var(--t1); padding:8px 16px; border-radius:6px; font-size:13px; text-decoration:none; margin-bottom:20px; transition:all .2s; }
        .btn-back:hover { background:var(--bg-3); }

        /* Modal */
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.8); z-index:100; justify-content:center; align-items:center; }
        .modal-overlay.active { display:flex; }
        .modal { background:var(--bg-1); border:1px solid var(--mid); border-radius:16px; padding:20px; max-width:90vw; max-height:90vh; overflow:auto; animation:modalIn .2s ease; }
        .modal img, .modal iframe { max-width:100%; max-height:70vh; border-radius:8px; }
        .modal-close { position:absolute; top:10px; right:10px; background:none; border:none; color:var(--t4); font-size:20px; cursor:pointer; }

        @keyframes modalIn { from{opacity:0;transform:scale(.95);} to{opacity:1;transform:scale(1);} }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-mark"><i class="fa-solid fa-graduation-cap"></i></div>
        <span class="logo-text">SIMAKA</span>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="kegiatan.php" class="nav-item active"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
        <a href="media.php" class="nav-item"><i class="fa-solid fa-play"></i> Media</a>
    </nav>
    <div class="sidebar-footer"><i class="fa-solid fa-circle" style="color:var(--g5);font-size:6px;"></i> Online</div>
</div>

<div class="main">
    <div class="topbar">
        <div class="breadcrumb"><a href="kegiatan.php" style="color:var(--t4);text-decoration:none;">Kegiatan</a> / <span style="color:var(--t1);">Detail</span></div>
        <div class="user-menu">
            <div class="user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
            <button class="btn-logout" onclick="window.location.href='logout.php'"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
        </div>
    </div>

    <div class="content">
        <a href="kegiatan.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>

        <div class="detail-header">
            <h2><?= htmlspecialchars($kegiatan['judul']) ?></h2>
            <div class="detail-meta">
                <span><i class="fa-solid fa-calendar"></i> <?= date('d M Y', strtotime($kegiatan['tanggal'])) ?></span>
                <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($kegiatan['lokasi'] ?: '-') ?></span>
                <span><i class="fa-solid fa-building"></i> <?= htmlspecialchars($kegiatan['penyelenggara'] ?: '-') ?></span>
            </div>
        </div>

        <?php if ($kegiatan['deskripsi']): ?>
        <div class="card">
            <div class="card-title"><i class="fa-solid fa-align-left"></i> Deskripsi</div>
            <p style="font-size:14px; color:var(--t2); line-height:1.6;"><?= nl2br(htmlspecialchars($kegiatan['deskripsi'])) ?></p>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-title"><i class="fa-solid fa-file-signature"></i> Tanda Tangan Digital</div>
            <?php if ($kegiatan['ttd_path']): ?>
                <img src="<?= htmlspecialchars($kegiatan['ttd_path']) ?>" class="ttd-preview" alt="TTD" onclick="openImageModal('<?= $kegiatan['ttd_path'] ?>')" style="cursor:pointer;">
            <?php else: ?>
                <p style="color:var(--t6);">Belum ada TTD.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-title"><i class="fa-solid fa-paperclip"></i> Dokumen Terlampir</div>
            <?php if (count($dokumen) > 0): ?>
            <div class="doc-grid">
                <?php foreach ($dokumen as $doc):
                    $ext = pathinfo($doc['nama_file'], PATHINFO_EXTENSION);
                    $isImage = in_array(strtolower($ext), ['jpg','jpeg','png','gif','bmp','webp']);
                    $isPDF = strtolower($ext) === 'pdf';
                ?>
                <div class="doc-item" onclick="<?= $isImage ? "openImageModal('{$doc['path_file']}')" : ($isPDF ? "openPDFModal('{$doc['path_file']}')" : "window.open('{$doc['path_file']}', '_blank')") ?>">
                    <i class="fa-solid <?= $isImage ? 'fa-image' : ($isPDF ? 'fa-file-pdf' : 'fa-file') ?>"></i>
                    <div class="doc-name"><?= htmlspecialchars($doc['nama_file']) ?></div>
                    <small style="color:var(--t6);"><?= round($doc['ukuran']/1024,1) ?> KB</small>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
                <p style="color:var(--t6);">Tidak ada dokumen.</p>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal-overlay" id="imageModal">
    <div class="modal" style="position:relative;">
        <button class="modal-close" onclick="closeImageModal()"><i class="fa-solid fa-xmark"></i></button>
        <img id="imagePreview" src="" alt="Preview">
    </div>
</div>

<!-- Modal Preview PDF -->
<div class="modal-overlay" id="pdfModal">
    <div class="modal" style="position:relative; width:80vw; height:80vh;">
        <button class="modal-close" onclick="closePDFModal()"><i class="fa-solid fa-xmark"></i></button>
        <iframe id="pdfPreview" src="" width="100%" height="100%" style="border:none;"></iframe>
    </div>
</div>

<script>
function openImageModal(url) {
    document.getElementById('imagePreview').src = url;
    document.getElementById('imageModal').classList.add('active');
}
function closeImageModal() {
    document.getElementById('imageModal').classList.remove('active');
    document.getElementById('imagePreview').src = '';
}
function openPDFModal(url) {
    document.getElementById('pdfPreview').src = url;
    document.getElementById('pdfModal').classList.add('active');
}
function closePDFModal() {
    document.getElementById('pdfModal').classList.remove('active');
    document.getElementById('pdfPreview').src = '';
}
</script>
</body>
</html>