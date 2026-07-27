<?php
/**
 * install.php
 * Jalankan file ini SATU KALI lewat browser setelah import database.sql,
 * untuk membuat akun admin default + akun contoh user (Nisa Muziyawati)
 * lengkap dengan data CV-nya. Setelah berhasil, sebaiknya file ini dihapus/di-rename.
 */
require_once __DIR__ . '/config/db.php';

$messages = [];
$alreadyInstalled = false;

// Cek apakah sudah pernah di-install (ada user admin)
$check = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role = 'admin'")->fetch();
if ($check['c'] > 0) {
    $alreadyInstalled = true;
} else {
    $pdo->beginTransaction();
    try {
        // 1) Admin default
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name, headline, is_default, is_active)
                                VALUES (:u, :p, 'admin', :fn, 'Administrator', 0, 1)");
        $stmt->execute([
            ':u' => 'admin',
            ':p' => password_hash('admin123', PASSWORD_DEFAULT),
            ':fn' => 'Administrator',
        ]);
        $messages[] = "Akun admin dibuat -> username: <b>admin</b> / password: <b>admin123</b>";

        // 2) User contoh: Nisa Muziyawati (dijadikan CV default)
        $stmt = $pdo->prepare("INSERT INTO users
            (username, password, role, full_name, headline, phone, email, instagram,
             birth_place, birth_date, gender, marital_status, address, about_me, is_default, is_active)
            VALUES
            (:u, :p, 'user', :fn, 'Mahasiswa', :phone, :email, :ig,
             :bp, :bd, :gender, :ms, :addr, :about, 1, 1)");
        $stmt->execute([
            ':u'     => 'nisa_muziyawati',
            ':p'     => password_hash('nisa123', PASSWORD_DEFAULT),
            ':fn'    => 'Nisa Muziyawati',
            ':phone' => '0812 2468 4962',
            ':email' => 'mnisaaa6@gmail.com',
            ':ig'    => '@ns_mzywt',
            ':bp'    => 'Bandung',
            ':bd'    => '2005-05-06',
            ':gender'=> 'Perempuan',
            ':ms'    => 'Belum Menikah',
            ':addr'  => 'Jl. Anggadireja Baleendah Bandung',
            ':about' => 'Saya adalah mahasiswa Teknik Informatika yang memiliki minat besar dalam bidang teknologi informasi, pengembangan web, dan pemrograman. Saya menguasai dasar-dasar HTML, CSS, dan Microsoft Office, serta memiliki kemampuan dalam mengoperasikan komputer dengan baik. Saya adalah pribadi yang teliti, disiplin, dan selalu bersemangat untuk mempelajari teknologi baru guna meningkatkan kemampuan di dunia informatika.',
        ]);
        $nisaId = (int)$pdo->lastInsertId();

        // Skills
        $skills = ['Mengoperasikan Komputer', 'Microsoft Office', 'HTML & CSS', 'Administrasi Perkantoran'];
        $stmt = $pdo->prepare("INSERT INTO skills (user_id, skill_name, sort_order) VALUES (:uid, :s, :o)");
        foreach ($skills as $i => $s) {
            $stmt->execute([':uid' => $nisaId, ':s' => $s, ':o' => $i]);
        }

        // Pendidikan
        $edu = [
            ['2010', '2011', 'TK Al Hikmah'],
            ['2011', '2017', 'SD Negeri Pasir Paros'],
            ['2017', '2020', 'SMP Negeri 1 Baleendah'],
            ['2020', '2023', 'SMK Widya Utama'],
            ['2023', 'Sekarang', 'Universitas Bale Bandung'],
        ];
        $stmt = $pdo->prepare("INSERT INTO education (user_id, year_start, year_end, institution, sort_order)
                                VALUES (:uid, :ys, :ye, :inst, :o)");
        foreach ($edu as $i => $row) {
            $stmt->execute([':uid' => $nisaId, ':ys' => $row[0], ':ye' => $row[1], ':inst' => $row[2], ':o' => $i]);
        }

        // Pengalaman kerja
        $exp = [
            ['2020', '2021', 'PT BPR Kerta Raharja (Perseroda) Kantor Pusat Operasional', 'PKL'],
            ['2020', '2021', 'Bank BJB Kantor Cabang Soreang', 'PKL'],
        ];
        $stmt = $pdo->prepare("INSERT INTO experience (user_id, year_start, year_end, place, position, sort_order)
                                VALUES (:uid, :ys, :ye, :place, :pos, :o)");
        foreach ($exp as $i => $row) {
            $stmt->execute([':uid' => $nisaId, ':ys' => $row[0], ':ye' => $row[1], ':place' => $row[2], ':pos' => $row[3], ':o' => $i]);
        }

        // Media sosial tambahan
        $stmt = $pdo->prepare("INSERT INTO socials (user_id, platform, value) VALUES (:uid, :plat, :val)");
        $stmt->execute([':uid' => $nisaId, ':plat' => 'Instagram', ':val' => '@ns_mzywt']);

        $messages[] = "Akun user contoh dibuat -> username: <b>nisa_muziyawati</b> / password: <b>nisa123</b> (dijadikan CV default)";

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $messages[] = "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Install - Aplikasi CV</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-box">
    <h2>Setup Aplikasi CV</h2>
    <?php if ($alreadyInstalled): ?>
        <p class="alert alert-info">Aplikasi sudah pernah di-install sebelumnya. Tidak ada perubahan dilakukan.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($messages as $m): ?>
                <li><?= $m ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="alert alert-warning">Demi keamanan, hapus atau ganti nama file <code>install.php</code> ini setelah selesai.</p>
    <?php endif; ?>
    <div class="auth-links">
        <a href="index.php">Lihat CV Default</a> |
        <a href="login.php">Login User</a> |
        <a href="Admin/login.php">Login Admin</a>
    </div>
</div>
</body>
</html>
