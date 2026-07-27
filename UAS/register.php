<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'Admin/index.php' : 'dashboard.php');
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    $reserved = ['admin', 'login', 'logout', 'register', 'dashboard', 'index', 'cv', 'install', 'config', 'includes', 'assets', 'database'];

    if ($username === '' || $full_name === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_\-]+$/', $username)) {
        $error = 'Username hanya boleh huruf, angka, underscore, dan strip (tanpa spasi) karena dipakai sebagai alamat CV.';
    } elseif (in_array(strtolower($username), $reserved, true)) {
        $error = 'Username tersebut sudah dipakai sistem, silakan pilih username lain.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah dipakai, silakan pilih username lain.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name, is_active)
                                    VALUES (?, ?, 'user', ?, 1)");
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $full_name]);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun - Aplikasi CV</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-box">
    <h2>Daftar Akun Baru</h2>
    <?php if ($success): ?>
        <div class="alert alert-success">Akun berhasil dibuat! Silakan <a href="login.php">login</a> untuk mulai mengisi CV Anda.</div>
    <?php else: ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Username (dipakai sebagai alamat CV, contoh: nisa_muziyawati)</label>
                <input type="text" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password2" required>
            </div>
            <button type="submit" class="btn btn-block">Daftar</button>
        </form>
    <?php endif; ?>
    <div class="auth-links">
        Sudah punya akun? <a href="login.php">Login di sini</a><br>
        <a href="index.php">&larr; Lihat CV Default</a>
    </div>
</div>
</body>
</html>
