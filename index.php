<?php
require 'koneksi.php';
require 'ikon.php';

$stat = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status IN ('menunggu','diverifikasi')), 0) AS menunggu,
        COALESCE(SUM(status = 'diproses'), 0) AS diproses,
        COALESCE(SUM(status = 'selesai'), 0) AS selesai
     FROM laporan"
)->fetch();

$kategori = $pdo->query(
    'SELECT id_kategori, nama_kategori, deskripsi, ikon
     FROM kategori_masalah
     ORDER BY nama_kategori'
)->fetchAll();

$laporanTerbaru = $pdo->query(
    "SELECT l.kode_laporan, l.judul, l.status, l.lokasi_kejadian, l.created_at,
            k.nama_kategori,
            CASE WHEN l.is_anonim = 1 THEN 'Anonim' ELSE l.nama_pelapor END AS pelapor
     FROM laporan l
     JOIN kategori_masalah k ON k.id_kategori = l.id_kategori
     ORDER BY l.created_at DESC
     LIMIT 8"
)->fetchAll();

$total   = (int)$stat['total'];
$selesai = (int)$stat['selesai'];
$persen  = $total > 0 ? (int)round($selesai / $total * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaduan Lingkungan RT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<a class="skip-link" href="#konten">Lewati ke konten</a>

<header class="navbar">
    <div class="container nav-inner">
        <a href="index.php" class="brand">
            <?= tile('leaf', 'green', 'sm') ?>
            <span>Pengaduan Lingkungan RT</span>
        </a>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="index.php" class="active" aria-current="page">Beranda</a>
            <a href="cek_laporan.php">Cek status</a>
            <a href="buat_laporan.php" class="nav-cta">Buat laporan</a>
        </nav>
    </div>
</header>

<main id="konten">

    <!-- Hero -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-copy">
                <h1>Laporkan masalah di lingkungan RT Anda</h1>
                <p class="lead">Sampah menumpuk, got tersumbat, atau lampu jalan padam? Tulis laporannya, pengurus RT menindaklanjuti, dan Anda bisa memantau prosesnya sampai selesai.</p>

                <div class="hero-actions">
                    <a href="buat_laporan.php" class="btn btn-accent btn-lg">
                        <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" fill="none"/></svg>
                        Buat laporan
                    </a>
                </div>

                <form class="lookup" action="cek_laporan.php" method="get">
                    <label for="kode">Sudah punya kode laporan?</label>
                    <div class="lookup-field">
                        <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="9" cy="9" r="5.5" stroke="currentColor" stroke-width="1.8" fill="none"/><path d="m13.5 13.5 3.5 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <input type="text" id="kode" name="kode" placeholder="Masukkan kode laporan" autocomplete="off">
                        <button type="submit">Cek status</button>
                    </div>
                </form>
            </div>

            <!-- Adegan 3D: peta lingkungan berlapis -->
            <div class="scene">
                <div class="iso" aria-hidden="true">
                    <?php for ($i = 0; $i < 7; $i++): ?><span class="layer base" style="--z: <?= $i * 3 ?>px"></span><?php endfor; ?>
                    <?php for ($i = 0; $i < 7; $i++): ?><span class="layer mid" style="--z: <?= 26 + $i * 3 ?>px"></span><?php endfor; ?>
                    <span class="layer top" style="--z: 50px">
                        <i class="blk b1"></i><i class="blk b2"></i><i class="blk b3"></i><i class="blk b4"></i><i class="blk park"></i>
                    </span>
                </div>
                <div class="ground-shadow" aria-hidden="true"></div>

                <svg class="pin" width="88" height="110" viewBox="0 0 96 120" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="pinG" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#ffd985"/><stop offset="1" stop-color="#e48a10"/>
                        </linearGradient>
                        <linearGradient id="pinS" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".24"/>
                        </linearGradient>
                    </defs>
                    <path d="M48 4C27 4 11 20 11 41c0 27 37 73 37 73s37-46 37-73C85 20 69 4 48 4Z" fill="url(#pinG)"/>
                    <path d="M48 4C69 4 85 20 85 41c0 27-37 73-37 73V4Z" fill="url(#pinS)"/>
                    <circle cx="48" cy="41" r="17" fill="#fff"/>
                    <circle cx="48" cy="41" r="9" fill="#0e4442"/>
                    <path d="M24 28c4-10 13-16 24-16" fill="none" stroke="#fff" stroke-opacity=".65" stroke-width="4" stroke-linecap="round"/>
                </svg>

                <div class="float-card ring-card" role="group" aria-label="Tingkat penyelesaian laporan">
                    <div class="ring" style="--p: <?= $persen ?>">
                        <div class="ring-core">
                            <strong><?= $persen ?>%</strong>
                        </div>
                    </div>
                    <p>
                        <?php if ($total > 0): ?>
                            <strong><?= $selesai ?> dari <?= $total ?></strong> laporan sudah selesai
                        <?php else: ?>
                            Belum ada laporan masuk
                        <?php endif; ?>
                    </p>
                </div>

                <div class="float-card chip-card">
                    <?= tile('gear', 'blue', 'xs') ?>
                    <p><strong><?= (int)$stat['diproses'] ?></strong> sedang diproses</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik -->
    <div class="container">
        <section class="statband" aria-label="Statistik laporan">
            <div class="stat">
                <?= tile('doc', 'teal') ?>
                <span class="stat-num"><?= (int)$stat['total'] ?></span>
                <span class="stat-label">Total laporan</span>
            </div>
            <div class="stat">
                <?= tile('clock', 'amber') ?>
                <span class="stat-num"><?= (int)$stat['menunggu'] ?></span>
                <span class="stat-label">Menunggu</span>
            </div>
            <div class="stat">
                <?= tile('gear', 'blue') ?>
                <span class="stat-num"><?= (int)$stat['diproses'] ?></span>
                <span class="stat-label">Diproses</span>
            </div>
            <div class="stat">
                <?= tile('check', 'green') ?>
                <span class="stat-num"><?= (int)$stat['selesai'] ?></span>
                <span class="stat-label">Selesai</span>
            </div>
        </section>
    </div>

    <!-- Kategori -->
    <section class="container block">
        <div class="block-head">
            <h2>Apa yang ingin Anda laporkan?</h2>
            <p>Pilih jenis masalah, formulir akan terisi sesuai pilihan Anda.</p>
        </div>
        <?php if (!$kategori): ?>
            <p class="empty">Kategori laporan belum tersedia.</p>
        <?php else: ?>
            <div class="kategori-grid">
                <?php foreach ($kategori as $k): ?>
                    <?php [$gl, $tone] = kategori_visual($k['nama_kategori']); ?>
                    <a class="kategori-item" data-tilt href="buat_laporan.php?kategori=<?= (int)$k['id_kategori'] ?>">
                        <?= tile($gl, $tone) ?>
                        <span class="kategori-text">
                            <strong><?= e($k['nama_kategori']) ?></strong>
                            <small><?= e($k['deskripsi']) ?></small>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Laporan terbaru -->
    <section class="container block">
        <div class="block-head">
            <h2>Laporan terbaru di lingkungan</h2>
            <p>Laporan warga yang baru masuk beserta statusnya.</p>
        </div>
        <?php if (!$laporanTerbaru): ?>
            <div class="empty-box">
                <?= tile('pin', 'teal', 'lg') ?>
                <p>Belum ada laporan. Ada masalah di sekitar Anda?</p>
                <a href="buat_laporan.php" class="btn btn-primary">Buat laporan pertama</a>
            </div>
        <?php else: ?>
            <ul class="reports">
                <?php foreach ($laporanTerbaru as $l): ?>
                    <?php [$gl, $tone] = kategori_visual($l['nama_kategori']); ?>
                    <li class="report">
                        <?= tile($gl, $tone, 'sm') ?>
                        <div class="report-main">
                            <span class="report-title"><?= e($l['judul']) ?></span>
                            <span class="report-meta">
                                <span class="chip"><?= e($l['nama_kategori']) ?></span>
                                <span class="meta-item">
                                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 18s6-5.2 6-10a6 6 0 1 0-12 0c0 4.8 6 10 6 10Z" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="10" cy="8" r="2.2" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                                    <?= e($l['lokasi_kejadian'] ?: 'Lokasi belum dicantumkan') ?>
                                </span>
                                <span class="meta-item">Pelapor: <?= e($l['pelapor']) ?></span>
                            </span>
                        </div>
                        <div class="report-side">
                            <span class="badge badge-<?= e($l['status']) ?>"><?= e(label_status($l['status'])) ?></span>
                            <span class="report-date"><?= e(tgl_indo($l['created_at'])) ?></span>
                            <span class="report-code"><?= e($l['kode_laporan']) ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <!-- Cara kerja -->
    <section class="container block">
        <div class="block-head">
            <h2>Bagaimana laporan ditangani</h2>
            <p>Empat tahap dari laporan masuk sampai masalah selesai.</p>
        </div>
        <ol class="steps">
            <li data-tilt>
                <span class="step-top"><?= tile('pen', 'teal') ?><span class="step-no">1</span></span>
                <h3>Tulis laporan</h3>
                <p>Pilih jenis masalah, isi lokasi, lalu ceritakan kejadiannya. Foto bisa dilampirkan.</p>
            </li>
            <li data-tilt>
                <span class="step-top"><?= tile('shield', 'amber') ?><span class="step-no">2</span></span>
                <h3>Diverifikasi pengurus RT</h3>
                <p>Pengurus memeriksa laporan dan menentukan seberapa mendesak masalahnya.</p>
            </li>
            <li data-tilt>
                <span class="step-top"><?= tile('gear', 'blue') ?><span class="step-no">3</span></span>
                <h3>Ditangani petugas</h3>
                <p>Petugas turun ke lokasi dan memperbarui status selama pengerjaan.</p>
            </li>
            <li data-tilt>
                <span class="step-top"><?= tile('check', 'green') ?><span class="step-no">4</span></span>
                <h3>Selesai</h3>
                <p>Cek hasil penanganan kapan saja memakai kode laporan Anda.</p>
            </li>
        </ol>
    </section>

    <!-- Ajakan -->
    <div class="container">
        <section class="cta-band">
            <div>
                <h2>Ada masalah di sekitar Anda?</h2>
                <p>Laporan Anda membantu lingkungan RT tetap bersih dan aman.</p>
            </div>
            <a href="buat_laporan.php" class="btn btn-accent btn-lg">Buat laporan</a>
        </section>
    </div>

</main>

<footer class="footer">
    <div class="container footer-inner">
        <div>
            <strong>Pengaduan Lingkungan RT</strong>
            <p>Bersama wujudkan lingkungan yang lebih baik.</p>
        </div>
        <nav aria-label="Tautan footer">
            <a href="buat_laporan.php">Buat laporan</a>
            <a href="cek_laporan.php">Cek status</a>
        </nav>
        <small>&copy; <?= date('Y') ?> Sistem Informasi Pengaduan RT</small>
    </div>
</footer>

<script>
// Efek miring 3D halus saat kursor bergerak di atas kartu (perangkat dengan mouse saja)
(function () {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches || !matchMedia('(hover: hover)').matches) return;
    document.querySelectorAll('[data-tilt]').forEach(function (el) {
        el.addEventListener('mousemove', function (ev) {
            var r = el.getBoundingClientRect();
            var x = (ev.clientX - r.left) / r.width - 0.5;
            var y = (ev.clientY - r.top) / r.height - 0.5;
            el.style.transform = 'perspective(800px) rotateX(' + (-y * 7).toFixed(2) + 'deg) rotateY(' + (x * 9).toFixed(2) + 'deg) translateY(-4px)';
        });
        el.addEventListener('mouseleave', function () { el.style.transform = ''; });
    });
})();
</script>
</body>
</html>