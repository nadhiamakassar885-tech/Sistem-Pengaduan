<?php
require 'koneksi.php';
require 'ikon.php';

$kategori = $pdo->query(
    'SELECT id_kategori, nama_kategori
     FROM kategori_masalah
     ORDER BY nama_kategori'
)->fetchAll();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


$errors = [];
$values = [
    'nama_pelapor' => '',
    'no_telepon' => '',
    'id_kategori' => (string)($_GET['kategori'] ?? ''),
    'judul' => '',
    'lokasi_kejadian' => '',
    'deskripsi' => '',
    'is_anonim' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nama_pelapor', 'no_telepon', 'id_kategori', 'judul', 'lokasi_kejadian', 'deskripsi'] as $field) {
        $values[$field] = trim((string)($_POST[$field] ?? ''));
    }
    $values['is_anonim'] = isset($_POST['is_anonim']);

    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman dan coba kembali.';
    }
    if ($values['nama_pelapor'] === '' || mb_strlen($values['nama_pelapor']) > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if ($values['no_telepon'] === '' || mb_strlen($values['no_telepon']) > 30) {
        $errors[] = 'Nomor telepon wajib diisi dan maksimal 30 karakter.';
    }
    if (!preg_match('/^[0-9]+$/', $values['id_kategori'])) {
        $errors[] = 'Silakan pilih kategori laporan.';
    } else {
        $cekKategori = $pdo->prepare('SELECT COUNT(*) FROM kategori_masalah WHERE id_kategori = ?');
        $cekKategori->execute([$values['id_kategori']]);
        if (!$cekKategori->fetchColumn()) {
            $errors[] = 'Kategori yang dipilih tidak tersedia.';
        }
    }
    if ($values['judul'] === '' || mb_strlen($values['judul']) > 150) {
        $errors[] = 'Judul wajib diisi dan maksimal 150 karakter.';
    }
    if ($values['lokasi_kejadian'] === '' || mb_strlen($values['lokasi_kejadian']) > 255) {
        $errors[] = 'Lokasi wajib diisi dan maksimal 255 karakter.';
    }
    if ($values['deskripsi'] === '') {
        $errors[] = 'Ceritakan detail masalah yang terjadi.';
    }

    if (!$errors) {
        $kodeLaporan = 'RT-' . strtoupper(bin2hex(random_bytes(6)));
        $stmt = $pdo->prepare(
            'INSERT INTO laporan
                (kode_laporan, id_kategori, nama_pelapor, no_telepon, judul, deskripsi, lokasi_kejadian, is_anonim)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $kodeLaporan,
            (int)$values['id_kategori'],
            $values['nama_pelapor'],
            $values['no_telepon'],
            $values['judul'],
            $values['deskripsi'],
            $values['lokasi_kejadian'],
            $values['is_anonim'] ? 1 : 0,
        ]);

        $_SESSION['kode_laporan_baru'] = $kodeLaporan;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: buat_laporan.php?berhasil=1');
        exit;
    }
}

$kodeLaporanBaru = null;
if (isset($_GET['berhasil'], $_SESSION['kode_laporan_baru'])) {
    $kodeLaporanBaru = $_SESSION['kode_laporan_baru'];
    unset($_SESSION['kode_laporan_baru']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Laporan - Pengaduan Lingkungan RT</title>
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
            <a href="cek_laporan.php">Cek status</a>
            <a href="buat_laporan.php" class="nav-cta active" aria-current="page">Buat laporan</a>
        </nav>
    </div>
</header>

<main id="konten" class="container page-content">
    <section class="card form-card">
        <h1 class="page-title">Buat Laporan</h1>
        <p class="intro">Isi informasi berikut dengan jelas. Simpan kode laporan yang muncul setelah pengiriman untuk mengecek statusnya.</p>

        <?php if ($kodeLaporanBaru): ?>
            <div class="notice notice-success" role="status">
                Laporan berhasil dikirim. Simpan kode laporan Anda:
                <strong class="tracking-code"><?= e($kodeLaporanBaru) ?></strong>
                <a href="cek_laporan.php">Cek status laporan</a>
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="notice notice-error" role="alert">
                <strong>Laporan belum dapat dikirim:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!$kategori): ?>
            <p class="notice notice-error">Belum ada kategori aktif. Periksa kembali data kategori pada database.</p>
        <?php else: ?>
            <form method="post" class="report-form">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <div class="form-grid">
                    <div class="field">
                        <label for="nama_pelapor">Nama pelapor</label>
                        <input id="nama_pelapor" name="nama_pelapor" maxlength="100" value="<?= e($values['nama_pelapor']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="no_telepon">Nomor telepon / WhatsApp</label>
                        <input id="no_telepon" name="no_telepon" type="tel" maxlength="30" value="<?= e($values['no_telepon']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="id_kategori">Jenis masalah</label>
                        <select id="id_kategori" name="id_kategori" required>
                            <option value="">Pilih kategori</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= (int)$k['id_kategori'] ?>" <?= $values['id_kategori'] === (string)$k['id_kategori'] ? 'selected' : '' ?>>
                                    <?= e($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="judul">Judul laporan</label>
                        <input id="judul" name="judul" maxlength="150" value="<?= e($values['judul']) ?>" required>
                    </div>
                    <div class="field field-full">
                        <label for="lokasi_kejadian">Lokasi kejadian</label>
                        <input id="lokasi_kejadian" name="lokasi_kejadian" maxlength="255" value="<?= e($values['lokasi_kejadian']) ?>" placeholder="Contoh: Jalan Melati, dekat pos RT" required>
                    </div>
                    <div class="field field-full">
                        <label for="deskripsi">Detail masalah</label>
                        <textarea id="deskripsi" name="deskripsi" rows="6" required><?= e($values['deskripsi']) ?></textarea>
                    </div>
                </div>
                <label class="checkbox-field">
                    <input type="checkbox" name="is_anonim" value="1" <?= $values['is_anonim'] ? 'checked' : '' ?>>
                    Samarkan nama saya pada daftar laporan publik
                </label>
                <button type="submit" class="btn btn-primary">Kirim Laporan</button>
            </form>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <div class="container">Bersama Wujudkan Lingkungan yang Lebih Baik · <?= date('Y') ?></div>
</footer>
</body>
</html>
