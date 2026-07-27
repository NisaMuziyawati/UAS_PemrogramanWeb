<?php
// Membutuhkan $pageTitle dan $activeMenu sebelum di-include
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> - Aplikasi CV</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <div class="admin-sidebar">
        <div class="brand">📄 Admin CV Panel</div>
        <a href="index.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
        <a href="users.php" class="<?= $activeMenu === 'users' ? 'active' : '' ?>">👥 Kelola User</a>
        <a href="../index.php" target="_blank">🌐 Lihat CV Default</a>
        <a href="logout.php">🚪 Logout (<?= e($_SESSION['username'] ?? '') ?>)</a>
    </div>
    <div class="admin-main">
