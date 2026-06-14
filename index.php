<?php
session_start();
require_once 'includes/config.php';
// Cek jika sudah login, langsung ke dashboard
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// Proses login ketika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $pwd = $_POST['password'] ?? '';

    if (empty($nim) || empty($pwd)) {
        $error = 'NIM dan password harus diisi.';
    } else {
        // Cek ke database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE nim = ?");
        $stmt->execute([$nim]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($pwd, $user['password'])) {
            $_SESSION['user'] = [
                'id'   => $user['id'],
                'nim'  => $user['nim'],
                'nama' => $user['nama'],
                'role' => $user['role']
            ];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'NIM atau kata sandi tidak valid.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAKA — Masuk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg-0: #040B17;
            --bg-1: #07111F;
            --bg-2: #0C1A2E;
            --bg-3: #102240;
            --b5: #3B82F6;
            --b6: #2563EB;
            --c5: #06B6D4;
            --c6: #0891B2;
            --g5: #22C55E;
            --t1: #F8FAFC;
            --t2: #CBD5E1;
            --t4: #64748B;
            --t6: #334155;
            --err: #FCA5A5;
            --err-bg: rgba(239,68,68,.08);
            --err-bd: rgba(239,68,68,.22);
            --soft: rgba(148,163,184,.06);
            --mid: rgba(148,163,184,.12);
            --str: rgba(148,163,184,.22);
            --gbl: rgba(37,99,235,.22);
            --gbh: rgba(37,99,235,.35);
            --gcl: rgba(6,182,212,.15);
        }

        html, body { height: 100%; overflow: hidden; }
        body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg-0); color: var(--t1); }

        .root { display: grid; grid-template-columns: 1fr 448px; height: 100vh; }

        /* ─── Left Panel ───────────────── */
        .lp { position: relative; background: var(--bg-1); overflow: hidden; }
        #cv { position: absolute; inset: 0; width: 100%; height: 100%; }
        .lp-in { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; padding: 44px 52px; }
        .logo { display: flex; align-items: center; gap: 14px; animation: fromLeft .65s cubic-bezier(.16,1,.3,1) .08s both; }
        .logo-mark { width: 46px; height: 46px; border-radius: 14px; flex-shrink: 0; background: linear-gradient(135deg, var(--b6), var(--c5)); display: flex; align-items: center; justify-content: center; font-size: 21px; color: #fff; box-shadow: 0 0 0 1px rgba(255,255,255,.1), 0 8px 32px var(--gbl); }
        .logo-name { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; font-weight: 700; letter-spacing: -.3px; color: var(--t1); display: block; }
        .logo-sub { font-size: 10.5px; color: var(--t4); letter-spacing: .3px; display: block; margin-top: 2px; }
        .hero { flex: 1; display: flex; flex-direction: column; justify-content: center; padding-right: 20px; }
        .eyebrow { font-size: 10.5px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--c5); margin-bottom: 18px; display: flex; align-items: center; gap: 6px; animation: fromLeft .65s cubic-bezier(.16,1,.3,1) .2s both; }
        .hl { font-family: 'Plus Jakarta Sans', sans-serif; font-size: clamp(30px, 2.8vw, 46px); font-weight: 800; line-height: 1.08; letter-spacing: -2px; color: var(--t1); margin-bottom: 20px; animation: fromLeft .65s cubic-bezier(.16,1,.3,1) .3s both; }
        .hl em { font-style: normal; background: linear-gradient(95deg, var(--b5), var(--c5)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .tgl { font-size: 14.5px; line-height: 1.75; color: var(--t4); max-width: 400px; margin-bottom: 44px; animation: fromLeft .65s cubic-bezier(.16,1,.3,1) .38s both; }
        .stats { display: flex; gap: 0; animation: fromLeft .65s cubic-bezier(.16,1,.3,1) .46s both; }
        .si { display: flex; flex-direction: column; gap: 5px; padding-right: 28px; }
        .si:not(:first-child) { padding-left: 28px; border-left: 1px solid var(--mid); }
        .sv { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 27px; font-weight: 800; color: var(--t1); letter-spacing: -1px; line-height: 1; }
        .sl { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: var(--t4); display: flex; align-items: center; gap: 4px; }
        .sl i { font-size: 9px; color: var(--c5); }
        .lft { font-size: 11.5px; color: var(--t6); display: flex; align-items: center; gap: 5px; animation: fadeUp .6s ease .9s both; }
        .nc-pos { position: absolute; }
        .nc-pos-1 { right: 38px; top: 42%; }
        .nc-pos-2 { right: 38px; top: 57%; }
        .nc { background: rgba(11,26,46,.84); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1px solid var(--mid); border-radius: 16px; padding: 15px 19px; min-width: 192px; }
        .nc-1 { animation: cardIn .7s cubic-bezier(.16,1,.3,1) .6s both, bob1 4.2s ease-in-out 1.3s infinite; }
        .nc-2 { animation: cardIn .7s cubic-bezier(.16,1,.3,1) .76s both, bob2 5s ease-in-out 1.46s infinite reverse; }
        .nc-lbl { font-size: 9.5px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; color: var(--t4); margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
        .nc-lbl i { font-size: 10px; color: var(--c5); }
        .nc-val { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 19px; font-weight: 700; color: var(--t1); line-height: 1.15; }
        .nc-sub { font-size: 11.5px; color: var(--c5); margin-top: 5px; display: flex; align-items: center; gap: 7px; }
        .pdot { width: 7px; height: 7px; border-radius: 50%; background: var(--g5); flex-shrink: 0; animation: pdot 2s ease-in-out infinite; }
        .lp::after { content: ''; position: absolute; top: 0; right: 0; width: 1px; height: 100%; background: linear-gradient(to bottom, transparent 0%, var(--b6) 40%, var(--c5) 60%, transparent 100%); opacity: .18; }

        /* ─── Right Panel ─────────────── */
        .rp { background: var(--bg-0); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 48px; position: relative; overflow: hidden; }
        .rp::before { content: ''; position: absolute; top: -120px; right: -120px; width: 420px; height: 420px; background: radial-gradient(circle, rgba(37,99,235,.07) 0%, transparent 65%); animation: glowPulse 7s ease-in-out infinite; pointer-events: none; }
        .rp::after { content: ''; position: absolute; bottom: -80px; left: -80px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(6,182,212,.05) 0%, transparent 65%); animation: glowPulse 8s ease-in-out 2s infinite reverse; pointer-events: none; }
        .lc { width: 100%; max-width: 365px; position: relative; z-index: 1; }
        .ch { margin-bottom: 30px; animation: fromRight .6s cubic-bezier(.16,1,.3,1) .14s both; }
        .ch-eye { font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--t6); margin-bottom: 11px; display: flex; align-items: center; gap: 7px; }
        .ch-eye::before { content: ''; display: inline-block; width: 20px; height: 1.5px; background: linear-gradient(90deg, var(--b6), var(--c5)); border-radius: 2px; }
        .ch-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 25px; font-weight: 700; color: var(--t1); letter-spacing: -.6px; line-height: 1.2; }
        .ch-sub { font-size: 13.5px; color: var(--t4); margin-top: 7px; line-height: 1.55; }
        .emsg { display: none; align-items: center; gap: 10px; background: var(--err-bg); border: 1px solid var(--err-bd); border-radius: 10px; padding: 11px 15px; font-size: 12.5px; color: var(--err); margin-bottom: 18px; }
        .emsg.on { display: flex; animation: shk .45s cubic-bezier(.36,.07,.19,.97) both; }
        .emsg i { flex-shrink: 0; font-size: 14px; }
        .fg { margin-bottom: 17px; }
        .fg:nth-child(1) { animation: fromRight .6s cubic-bezier(.16,1,.3,1) .24s both; }
        .fg:nth-child(2) { animation: fromRight .6s cubic-bezier(.16,1,.3,1) .32s both; }
        .flab { display: block; font-size: 11px; font-weight: 600; letter-spacing: .7px; text-transform: uppercase; color: var(--t4); margin-bottom: 8px; }
        .fi-wrap { position: relative; }
        .fi-ico { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-size: 14px; color: var(--t6); pointer-events: none; transition: color .22s; }
        .fi { width: 100%; height: 50px; padding: 0 46px 0 43px; background: var(--bg-2); border: 1px solid var(--soft); border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 13.5px; color: var(--t1); outline: none; transition: all .22s cubic-bezier(.4,0,.2,1); -webkit-appearance: none; }
        .fi::placeholder { color: var(--t6); }
        .fi:hover { border-color: var(--mid); background: var(--bg-2); }
        .fi:focus { border-color: var(--b6); background: var(--bg-3); box-shadow: 0 0 0 3px var(--gbl); }
        .fi-wrap:has(.fi:focus) .fi-ico { color: var(--b5); }
        .eye-btn { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--t6); font-size: 14px; display: flex; align-items: center; justify-content: center; padding: 5px; transition: color .2s; }
        .eye-btn:hover { color: var(--t4); }
        .fr { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; animation: fromRight .6s cubic-bezier(.16,1,.3,1) .4s both; }
        .cb-wrap { display: flex; align-items: center; gap: 9px; cursor: pointer; user-select: none; }
        .cb { width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid var(--str); background: transparent; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all .18s; }
        .cb.on { background: var(--b6); border-color: var(--b6); }
        .cb.on::after { content: ''; width: 4px; height: 7.5px; border: 1.5px solid #fff; border-top: none; border-left: none; transform: rotate(45deg) translateY(-1px); }
        .cb-txt { font-size: 12.5px; color: var(--t4); }
        .fl { font-size: 12.5px; color: var(--b5); text-decoration: none; transition: color .2s; }
        .fl:hover { color: var(--c5); }
        .sub-btn { width: 100%; height: 50px; background: linear-gradient(135deg, var(--b6) 0%, #1835B0 100%); border: none; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600; color: #fff; cursor: pointer; position: relative; overflow: hidden; transition: transform .22s, box-shadow .22s; animation: fromRight .6s cubic-bezier(.16,1,.3,1) .48s both; }
        .sub-btn:hover { transform: translateY(-1.5px); box-shadow: 0 14px 36px var(--gbh); }
        .sub-btn:active { transform: translateY(0); }
        .sub-btn::before { content: ''; position: absolute; top: -50%; left: -80%; width: 55%; height: 200%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.13), transparent); transform: skewX(-20deg); transition: left .45s; }
        .sub-btn:hover::before { left: 130%; }
        .btn-in { display: flex; align-items: center; justify-content: center; gap: 9px; position: relative; z-index: 1; }
        .spn { display: none; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
        .sub-btn.loading .btn-txt { opacity: .8; }
        .sub-btn.loading .spn { display: block; }
        .sub-btn.loading .b-ico { display: none; }
        .sub-btn.ok { background: linear-gradient(135deg, #059669, #064E3B); box-shadow: 0 0 0 0; }
        .sub-btn.ok:hover { box-shadow: 0 10px 28px rgba(5,150,105,.35); }
        .dv { display: flex; align-items: center; gap: 12px; margin: 20px 0; animation: fromRight .6s cubic-bezier(.16,1,.3,1) .56s both; }
        .dvl { flex: 1; height: 1px; background: var(--soft); }
        .dvt { font-size: 10.5px; color: var(--t6); letter-spacing: .5px; }
        .contact { font-size: 12px; color: var(--t6); text-align: center; line-height: 1.75; animation: fromRight .6s cubic-bezier(.16,1,.3,1) .62s both; }
        .contact strong { color: var(--t2); font-weight: 500; }
        .contact a { color: var(--b5); text-decoration: none; transition: color .2s; }
        .contact a:hover { color: var(--c5); }
        .rft { position: absolute; bottom: 26px; left: 50%; transform: translateX(-50%); width: 100%; max-width: 365px; text-align: center; font-size: 11px; color: var(--t6); animation: fadeUp .6s ease 1s both; }
        .rft a { color: inherit; text-decoration: none; margin: 0 7px; transition: color .2s; }
        .rft a:hover { color: var(--t4); }
        .rft-sep { opacity: .3; }

        /* Keyframes */
        @keyframes fromLeft { from { opacity: 0; transform: translateX(-22px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes fromRight { from { opacity: 0; transform: translateX(22px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes cardIn { from { opacity: 0; transform: translateX(18px) scale(.96); } to { opacity: 1; transform: translateX(0) scale(1); } }
        @keyframes bob1 { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-7px); } }
        @keyframes bob2 { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-6px); } }
        @keyframes pdot { 0%, 100% { box-shadow: 0 0 0 0 rgba(34,197,94,.55); } 50% { box-shadow: 0 0 0 5px rgba(34,197,94,0); } }
        @keyframes shk { 10%, 90% { transform: translateX(-2px); } 20%, 80% { transform: translateX(4px); } 30%, 50%, 70% { transform: translateX(-6px); } 40%, 60% { transform: translateX(6px); } }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes glowPulse { 0%, 100% { opacity: .7; } 50% { opacity: 1.4; } }
    </style>
</head>
<body>

<div class="root">

    <!-- Left Panel -->
    <div class="lp">
        <canvas id="cv"></canvas>
        <div class="lp-in">
            <div class="logo">
                <div class="logo-mark"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                    <span class="logo-name">SIMAKA</span>
                    <span class="logo-sub">Sistem Informasi Kegiatan Mahasiswa</span>
                </div>
            </div>

            <div class="hero">
                <div class="eyebrow">
                    <i class="fa-solid fa-shield-check"></i> Platform Manajemen Kampus
                </div>
                <h1 class="hl">
                    Kelola Kegiatan<br>
                    <em>Mahasiswa</em> dalam<br>
                    Satu Platform
                </h1>
                <p class="tgl">
                    Sistem terpadu untuk mengelola kegiatan, prestasi, dan administrasi mahasiswa secara efisien, transparan, dan real-time.
                </p>
                <div class="stats">
                    <div class="si">
                        <span class="sv" data-target="12400" data-sfx="K" id="sv1">0</span>
                        <span class="sl"><i class="fa-solid fa-user-graduate"></i> Mahasiswa Aktif</span>
                    </div>
                    <div class="si">
                        <span class="sv" data-target="384" id="sv2">0</span>
                        <span class="sl"><i class="fa-solid fa-calendar-check"></i> Kegiatan Tercatat</span>
                    </div>
                    <div class="si">
                        <span class="sv" data-target="97" data-sfx="%" id="sv3">0</span>
                        <span class="sl"><i class="fa-solid fa-star"></i> Tingkat Kepuasan</span>
                    </div>
                </div>
            </div>

            <div class="lft">
                <i class="fa-solid fa-globe" style="opacity: 0.7;"></i> &copy; 2025 SIMAKA &mdash; 
            </div>
        </div>

        <div class="nc-pos nc-pos-1">
            <div class="nc nc-1">
                <div class="nc-lbl"><i class="fa-solid fa-calendar-days"></i> Kegiatan Aktif</div>
                <div class="nc-val">47 Kegiatan</div>
                <div class="nc-sub"><span class="pdot"></span> Sedang berlangsung</div>
            </div>
        </div>
        <div class="nc-pos nc-pos-2">
            <div class="nc nc-2">
                <div class="nc-lbl"><i class="fa-solid fa-users"></i> Pendaftaran UKM</div>
                <div class="nc-val">Terbuka</div>
                <div class="nc-sub">Periode 2024 / 2025</div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="rp">
        <div class="lc">
            <div class="ch">
                <div class="ch-eye">
                    <i class="fa-solid fa-lock" style="color: var(--b5);"></i> Portal Akademik Terverifikasi
                </div>
                <h2 class="ch-title">Selamat Datang</h2>
                <p class="ch-sub">Masuk untuk mengakses portal kegiatan dan aktivitas mahasiswa.</p>
            </div>

            <?php if (isset($error)): ?>
            <div class="emsg on" id="eMsg">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm">
                <div class="fg">
                    <label class="flab">Nomor Induk Mahasiswa</label>
                    <div class="fi-wrap">
                        <i class="fa-solid fa-id-card fi-ico"></i>
                        <input type="text" class="fi" name="nim" id="nim" placeholder="Contoh: 20210001234" autocomplete="username" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>">
                    </div>
                </div>

                <div class="fg">
                    <label class="flab">Kata Sandi</label>
                    <div class="fi-wrap">
                        <i class="fa-solid fa-lock fi-ico"></i>
                        <input type="password" class="fi" name="password" id="pwd" placeholder="Masukkan kata sandi" autocomplete="current-password">
                        <button type="button" class="eye-btn" onclick="toggleEye()" aria-label="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye" id="eyeIco"></i>
                        </button>
                    </div>
                </div>

                <div class="fr">
                    <label class="cb-wrap" onclick="toggleCb()">
                        <div class="cb" id="cbEl"></div>
                        <span class="cb-txt">Ingat saya</span>
                    </label>
                    <a href="#" class="fl" id="flLink" onclick="doForgot(event)">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="sub-btn" id="subBtn">
                    <div class="btn-in">
                        <div class="spn" id="spnEl"></div>
                        <i class="fa-solid fa-right-to-bracket b-ico" id="btnIco"></i>
                        <span class="btn-txt" id="btnTxt">Masuk ke Sistem</span>
                    </div>
                </button>
            </form>

            <div class="dv">
                <div class="dvl"></div>
                <span class="dvt">atau</span>
                <div class="dvl"></div>
            </div>

            <p class="contact">
                <i class="fa-solid fa-circle-question" style="color: var(--c5);"></i> Belum memiliki akun? Hubungi <strong>Biro Kemahasiswaan</strong><br>
                atau email <a href="mailto:simaka@uni.ac.id"><i class="fa-solid fa-envelope"></i> simaka@uni.ac.id</a>
            </p>
        </div>

        <div class="rft">
            SIMAKA v2.5.0 &nbsp;&middot;&nbsp; Universitas Nusantara Indonesia<br>
            <span style="display:block;margin-top:5px;">
                <a href="#">Kebijakan Privasi</a><span class="rft-sep">&bull;</span>
                <a href="#">Bantuan</a><span class="rft-sep">&bull;</span>
                <a href="#">Syarat Layanan</a>
            </span>
        </div>
    </div>
</div>

<script>
    // Canvas particle network
    const cv = document.getElementById('cv');
    const cx = cv.getContext('2d');
    let pts = [];
    function resize() { cv.width = cv.offsetWidth; cv.height = cv.offsetHeight; }
    class Pt {
        constructor() { this.init(); }
        init() {
            this.x = Math.random() * cv.width;
            this.y = Math.random() * cv.height;
            this.vx = (Math.random() - .5) * .55;
            this.vy = (Math.random() - .5) * .55;
            this.r = Math.random() * 2 + .9;
            this.a = Math.random() * .42 + .15;
            this.teal = Math.random() > .5;
        }
        tick() {
            this.x += this.vx; this.y += this.vy;
            if (this.x < 0 || this.x > cv.width) this.vx *= -1;
            if (this.y < 0 || this.y > cv.height) this.vy *= -1;
        }
        draw() {
            cx.beginPath();
            cx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
            cx.fillStyle = this.teal ? `rgba(6,182,212,${this.a})` : `rgba(59,130,246,${this.a})`;
            cx.fill();
        }
    }
    function initPts() {
        pts = [];
        const n = Math.min(Math.floor(cv.width * cv.height / 12000), 80);
        for (let i = 0; i < n; i++) pts.push(new Pt());
    }
    function drawLines() {
        const D = 150;
        for (let i = 0; i < pts.length; i++) {
            for (let j = i + 1; j < pts.length; j++) {
                const dx = pts[i].x - pts[j].x;
                const dy = pts[i].y - pts[j].y;
                const d = Math.sqrt(dx * dx + dy * dy);
                if (d < D) {
                    cx.beginPath();
                    cx.moveTo(pts[i].x, pts[i].y);
                    cx.lineTo(pts[j].x, pts[j].y);
                    cx.strokeStyle = `rgba(59,130,246,${(1 - d / D) * .18})`;
                    cx.lineWidth = .7;
                    cx.stroke();
                }
            }
        }
    }
    (function loop() {
        cx.clearRect(0, 0, cv.width, cv.height);
        pts.forEach(p => { p.tick(); p.draw(); });
        drawLines();
        requestAnimationFrame(loop);
    })();
    resize();
    initPts();
    window.addEventListener('resize', () => { resize(); initPts(); });

    // Stat counter
    function countUp(el, target, sfx, dur) {
        let start = null;
        dur = dur || 1800;
        (function step(ts) {
            if (!start) start = ts;
            const p = Math.min((ts - start) / dur, 1);
            const ease = p < .5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
            const val = Math.round(ease * target);
            el.textContent = sfx === 'K' ? (val >= 1000 ? (val / 1000).toFixed(1) + 'K' : val) : val + (sfx || '');
            if (p < 1) requestAnimationFrame(step);
        })(performance.now());
    }
    setTimeout(() => {
        document.querySelectorAll('[data-target]').forEach(el => {
            countUp(el, +el.dataset.target, el.dataset.sfx || '');
        });
    }, 550);

    // Toggle checkbox & password
    let cbOn = false, eyeOn = false;
    function toggleCb() {
        cbOn = !cbOn;
        document.getElementById('cbEl').classList.toggle('on', cbOn);
    }
    function toggleEye() {
        eyeOn = !eyeOn;
        document.getElementById('pwd').type = eyeOn ? 'text' : 'password';
        document.getElementById('eyeIco').className = eyeOn ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
    }

    function doForgot(e) {
        e.preventDefault();
        const a = document.getElementById('flLink');
        a.textContent = 'Tautan dikirim ke email!';
        a.style.color = '#22C55E';
        setTimeout(() => { a.textContent = 'Lupa kata sandi?'; a.style.color = ''; }, 2800);
    }

    // Show error jika ada dari PHP
    <?php if (isset($error)): ?>
    document.getElementById('eMsg').classList.add('on');
    <?php endif; ?>
</script>
</body>
</html>