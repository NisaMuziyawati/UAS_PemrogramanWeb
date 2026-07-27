<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_admin();

$totalUsers   = $pdo->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch()['c'];
$totalActive  = $pdo->query("SELECT COUNT(*) c FROM users WHERE role='user' AND is_active=1")->fetch()['c'];
$totalInactive= $totalUsers - $totalActive;
$defaultUser  = $pdo->query("SELECT username, full_name FROM users WHERE is_default=1 LIMIT 1")->fetch();

$recent = $pdo->query("SELECT username, full_name, created_at FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="admin-header">
    <h1>Dashboard Admin</h1>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <div class="num"><?= (int)$totalUsers ?></div>
        <div class="label">Total User Terdaftar</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= (int)$totalActive ?></div>
        <div class="label">User Aktif</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= (int)$totalInactive ?></div>
        <div class="label">User Nonaktif</div>
    </div>
    <div class="stat-card">
        <div class="num" style="font-size:1.1rem;"><?= $defaultUser ? e($defaultUser['full_name'] ?: $defaultUser['username']) : '- belum diatur -' ?></div>
        <div class="label">CV Default Saat Ini</div>
    </div>
</div>

<div class="card">
    <h3>User Terbaru Mendaftar</h3>
    <table class="data-table">
        <thead><tr><th>Nama</th><th>Username</th><th>Tanggal Daftar</th><th>CV</th></tr></thead>
        <tbody>
        <?php if (!$recent): ?>
            <tr><td colspan="4">Belum ada user yang mendaftar.</td></tr>
        <?php else: foreach ($recent as $r): ?>
            <tr>
                <td><?= e($r['full_name'] ?: '-') ?></td>
                <td><?= e($r['username']) ?></td>
                <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
                <td><a href="../<?= e($r['username']) ?>" target="_blank">Lihat CV</a></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<p><a href="users.php" class="btn">Kelola Semua User &rarr;</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
