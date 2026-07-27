<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_admin();

$notice = '';

// ==== Aksi: set default CV ====
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'set_default') {
    $id = (int)$_GET['id'];
    $pdo->beginTransaction();
    $pdo->exec("UPDATE users SET is_default = 0");
    $pdo->prepare("UPDATE users SET is_default = 1 WHERE id = ?")->execute([$id]);
    $pdo->commit();
    $notice = 'CV default berhasil diperbarui.';
}

// ==== Aksi: toggle aktif/nonaktif ====
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'toggle_active') {
    $id = (int)$_GET['id'];
    $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ? AND role = 'user'")->execute([$id]);
    $notice = 'Status user berhasil diperbarui.';
}

// ==== Aksi: hapus user ====
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['role'] === 'user') {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]); // cascade menghapus education/experience/skills/socials
        $notice = 'User berhasil dihapus.';
    } else {
        $notice = 'User admin tidak dapat dihapus.';
    }
}

$users = $pdo->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Kelola User';
$activeMenu = 'users';
require __DIR__ . '/includes/header.php';
?>
<div class="admin-header">
    <h1>Kelola User</h1>
    <a href="../register.php" target="_blank" class="btn btn-sm">+ Tambah User (via halaman daftar)</a>
</div>

<?php if ($notice): ?><div class="alert alert-success"><?= e($notice) ?></div><?php endif; ?>

<div class="card">
    <table class="data-table">
        <thead>
        <tr>
            <th>Nama</th><th>Username</th><th>Email</th><th>Status</th><th>Default CV</th><th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$users): ?>
            <tr><td colspan="6">Belum ada user terdaftar.</td></tr>
        <?php else: foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['full_name'] ?: '-') ?></td>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email'] ?: '-') ?></td>
                <td>
                    <?= $u['is_active']
                        ? '<span class="badge badge-user">Aktif</span>'
                        : '<span class="badge badge-off">Nonaktif</span>' ?>
                </td>
                <td>
                    <?= $u['is_default'] ? '<span class="badge badge-default">Default</span>' : '-' ?>
                </td>
                <td class="action-links">
                    <a href="../<?= e($u['username']) ?>" target="_blank">Lihat</a>
                    <a href="edit_user.php?id=<?= $u['id'] ?>">Edit</a>
                    <?php if (!$u['is_default']): ?>
                        <a href="?action=set_default&id=<?= $u['id'] ?>">Jadikan Default</a>
                    <?php endif; ?>
                    <a href="?action=toggle_active&id=<?= $u['id'] ?>">
                        <?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </a>
                    <a href="?action=delete&id=<?= $u['id'] ?>"
                       onclick="return confirm('Yakin hapus user <?= e($u['username']) ?>? Semua data CV-nya akan ikut terhapus.');"
                       style="color:#c0392b;">Hapus</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
