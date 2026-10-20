<?php
// koneksi.php - koneksi database (PDO) + helper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = 'localhost';
$DB_NAME = 'db_pengaduan';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $ex) {
    die('Koneksi database gagal.');
}

// Escape output
function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Format tanggal Indonesia
function tgl_indo(?string $tanggal): string
{
    if (!$tanggal) return '-';
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Label status
function label_status(string $status): string
{
    $map = [
        'menunggu'     => 'Menunggu',
        'diverifikasi' => 'Diverifikasi',
        'diproses'     => 'Diproses',
        'selesai'      => 'Selesai',
        'ditolak'      => 'Ditolak',
    ];
    return $map[$status] ?? ucfirst($status);
}