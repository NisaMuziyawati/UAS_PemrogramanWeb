<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$asset_prefix = '';
$isDefaultView = true;

$stmt = $pdo->prepare("SELECT * FROM users WHERE is_default = 1 AND is_active = 1 LIMIT 1");
$stmt->execute();
$user = $stmt->fetch();

if (!$user) {
    ?>
    <!DOCTYPE html>
    <html lang="id"><head><meta charset="UTF-8"><title>CV - Belum Ada Default</title>
    <link rel="stylesheet" href="assets/css/style.css"></head>
    <body>
    <div class="topbar"><div class="brand">📄 Aplikasi CV</div>
        <nav><a href="login.php">Login</a> <a href="register.php">Daftar</a> <a href="Admin/login.php">Admin</a></nav>
    </div>
    <div class="empty-state">
        <h2>Belum ada CV default</h2>
        <p>Admin belum menentukan CV default yang ditampilkan di halaman ini. Silakan jalankan
           <code>install.php</code> terlebih dahulu, atau minta Admin memilih salah satu user sebagai default
           lewat panel Admin.</p>
    </div>
    </body></html>
    <?php
    exit;
}

$uid = $user['id'];
$education = $pdo->prepare("SELECT * FROM education WHERE user_id = ? ORDER BY sort_order");
$education->execute([$uid]); $education = $education->fetchAll();

$experience = $pdo->prepare("SELECT * FROM experience WHERE user_id = ? ORDER BY sort_order");
$experience->execute([$uid]); $experience = $experience->fetchAll();

$skills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY sort_order");
$skills->execute([$uid]); $skills = $skills->fetchAll();

$socials = $pdo->prepare("SELECT * FROM socials WHERE user_id = ?");
$socials->execute([$uid]); $socials = $socials->fetchAll();

require __DIR__ . '/includes/cv_view.php';
