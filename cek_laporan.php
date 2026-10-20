<?php
require 'koneksi.php';
require 'ikon.php';

$kode = strtoupper(trim((string)($_POST['kode_laporan'] ?? '')));
$telepon = trim((string)($_POST['no_telepon'] ?? ''));
$laporan = null;
$sudahCari = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($sudahCari && $kode !== '' && $telepon !== '') {
    $stmt = $pdo->prepare(
        'SELECT l.kode_laporan, l.judul, l.deskripsi, l.lokasi_kejadian, l.status, l.catatan_status, l.created_at, l.updated_at,
                k.nama_kategori
         FROM laporan l
         JOIN kategori_masalah k ON k.id_kategori = l.id_kategori
         WHERE l.kode_laporan = ? AND l.no_telepon = ?
         LIMIT 1'
    );
    $stmt->execute([$kode, $telepon]);
    $laporan = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Status - Pengaduan Lingkungan RT</title>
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
            <a href="index.php">Beranda</a>
            <a href="cek_laporan.php" class="active" aria-current="page">Cek status</a>
            <a href="buat_laporan.php" class="nav-cta">Buat laporan</a>
        </nav>
    </div>
</header>

<main id="konten" class="container page-content">
    <section class="card form-card">
        <h1 class="page-title">Cek Status Laporan</h1>
        <p class="intro">Masukkan kode laporan dan nomor telepon yang digunakan saat mengirim laporan.</p>
        <form method="post" class="report-form">
            <div class="form-grid">
                <div class="field">
                    <label for="kode_laporan">Kode laporan</label>
                    <input id="kode_laporan" name="kode_laporan" value="<?= e($kode) ?>" placeholder="Contoh: RT-1A2B3C4D5E6F" required>
                </div>
                <div class="field">
                    <label for="no_telepon">Nomor telepon / WhatsApp</label>
                    <input id="no_telepon" name="no_telepon" type="tel" value="<?= e($telepon) ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Cari Laporan</button>
        </form>

        <?php if ($sudahCari && (!$kode || !$telepon || !$laporan)): ?>
            <p class="notice notice-error" role="alert">Laporan tidak ditemukan. Periksa kembali kode laporan dan nomor telepon Anda.</p>
        <?php elseif ($laporan): ?>
            <section class="result-card" aria-label="Hasil pencarian laporan">
                <div class="result-heading">
                    <div>
                        <span class="meta">Kode laporan</span>
                        <strong><?= e($laporan['kode_laporan']) ?></strong>
                    </div>
                    <span class="badge badge-<?= e($laporan['status']) ?>"><?= e(label_status($laporan['status'])) ?></span>
                </div>
                <h2><?= e($laporan['judul']) ?></h2>
                <dl class="detail-list">
                    <div><dt>Kategori</dt><dd><?= e($laporan['nama_kategori']) ?></dd></div>
                    <div><dt>Lokasi</dt><dd><?= e($laporan['lokasi_kejadian']) ?></dd></div>
                    <div><dt>Tanggal laporan</dt><dd><?= e(tgl_indo($laporan['created_at'])) ?></dd></div>
                    <div><dt>Detail</dt><dd><?= nl2br(e($laporan['deskripsi'])) ?></dd></div>
                    <?php if ($laporan['catatan_status']): ?>
                        <div><dt>Catatan penanganan</dt><dd><?= nl2br(e($laporan['catatan_status'])) ?></dd></div>
                    <?php endif; ?>
                </dl>
            </section>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <div class="container">Bersama Wujudkan Lingkungan yang Lebih Baik · <?= date('Y') ?></div>
</footer>
</body>
</html>
