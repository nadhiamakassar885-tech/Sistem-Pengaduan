<?php
require 'koneksi.php';

if (!empty($_SESSION['id_user']) && ($_SESSION['role'] ?? '') === 'masyarakat') {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id_user, nama, password, role FROM `user` WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        $error = 'Email atau password salah.';
    } elseif ($user['role'] !== 'masyarakat') {
        $error = 'Halaman ini khusus untuk warga.';
    } else {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Pengaduan Lingkungan RT</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;
       font-family:Segoe UI,Roboto,Arial,sans-serif;background:linear-gradient(135deg,#e8f5ee,#eef3ff);padding:16px}
  .card{background:#fff;width:100%;max-width:380px;padding:32px;border-radius:16px;
        box-shadow:0 10px 30px rgba(20,60,40,.12)}
  h1{margin:0 0 4px;font-size:22px;color:#14532d}
  p.sub{margin:0 0 22px;color:#6b7280;font-size:14px}
  label{display:block;font-size:13px;font-weight:600;margin:14px 0 6px;color:#374151}
  input{width:100%;padding:11px 12px;border:1px solid #d1d5db;border-radius:10px;font-size:15px}
  input:focus{outline:2px solid #86efac;border-color:#16a34a}
  button{width:100%;margin-top:22px;padding:12px;border:0;border-radius:10px;background:#16a34a;
         color:#fff;font-size:15px;font-weight:600;cursor:pointer}
  button:hover{background:#15803d}
  .err{background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:10px;font-size:14px;margin-bottom:6px}
</style>
</head>
<body>
  <form class="card" method="post">
    <h1>Pengaduan Lingkungan RT</h1>
    <p class="sub">Masuk untuk membuat dan memantau laporan Anda.</p>
    <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">Masuk</button>
  </form>
</body>
</html>