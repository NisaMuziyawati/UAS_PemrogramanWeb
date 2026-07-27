<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';
require_login();

$uid = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name      = trim($_POST['full_name'] ?? '');
    $headline       = trim($_POST['headline'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $instagram      = trim($_POST['instagram'] ?? '');
    $birth_place    = trim($_POST['birth_place'] ?? '');
    $birth_date     = trim($_POST['birth_date'] ?? '') ?: null;
    $gender         = $_POST['gender'] ?? null;
    $marital_status = trim($_POST['marital_status'] ?? '');
    $address        = trim($_POST['address'] ?? '');
    $about_me       = trim($_POST['about_me'] ?? '');

    // Upload foto (opsional)
    $photoName = null;
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (isset($allowed[$ext]) && $_FILES['photo']['size'] <= 2 * 1024 * 1024) {
            $photoName = 'user_' . $uid . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/assets/img/' . $photoName);
        } else {
            $error = 'Foto harus format JPG/PNG dan maksimal 2MB.';
        }
    }

    if ($error === '') {
        $pdo->beginTransaction();
        try {
            if ($photoName) {
                $stmt = $pdo->prepare("UPDATE users SET full_name=?, headline=?, phone=?, email=?, instagram=?,
                    birth_place=?, birth_date=?, gender=?, marital_status=?, address=?, about_me=?, photo=? WHERE id=?");
                $stmt->execute([$full_name, $headline, $phone, $email, $instagram, $birth_place, $birth_date,
                    $gender, $marital_status, $address, $about_me, $photoName, $uid]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name=?, headline=?, phone=?, email=?, instagram=?,
                    birth_place=?, birth_date=?, gender=?, marital_status=?, address=?, about_me=? WHERE id=?");
                $stmt->execute([$full_name, $headline, $phone, $email, $instagram, $birth_place, $birth_date,
                    $gender, $marital_status, $address, $about_me, $uid]);
            }

            // Reset & simpan ulang pendidikan
            $pdo->prepare("DELETE FROM education WHERE user_id = ?")->execute([$uid]);
            $ys = $_POST['edu_year_start'] ?? [];
            $ye = $_POST['edu_year_end'] ?? [];
            $inst = $_POST['edu_institution'] ?? [];
            $stmtE = $pdo->prepare("INSERT INTO education (user_id, year_start, year_end, institution, sort_order) VALUES (?,?,?,?,?)");
            $order = 0;
            foreach ($inst as $i => $val) {
                $val = trim($val);
                if ($val === '') continue;
                $stmtE->execute([$uid, trim($ys[$i] ?? ''), trim($ye[$i] ?? ''), $val, $order++]);
            }

            // Reset & simpan ulang pengalaman
            $pdo->prepare("DELETE FROM experience WHERE user_id = ?")->execute([$uid]);
            $eys = $_POST['exp_year_start'] ?? [];
            $eye = $_POST['exp_year_end'] ?? [];
            $place = $_POST['exp_place'] ?? [];
            $pos = $_POST['exp_position'] ?? [];
            $stmtX = $pdo->prepare("INSERT INTO experience (user_id, year_start, year_end, place, position, sort_order) VALUES (?,?,?,?,?,?)");
            $order = 0;
            foreach ($place as $i => $val) {
                $val = trim($val);
                if ($val === '') continue;
                $stmtX->execute([$uid, trim($eys[$i] ?? ''), trim($eye[$i] ?? ''), $val, trim($pos[$i] ?? ''), $order++]);
            }

            // Reset & simpan ulang skill
            $pdo->prepare("DELETE FROM skills WHERE user_id = ?")->execute([$uid]);
            $skillNames = $_POST['skill_name'] ?? [];
            $stmtS = $pdo->prepare("INSERT INTO skills (user_id, skill_name, sort_order) VALUES (?,?,?)");
            $order = 0;
            foreach ($skillNames as $val) {
                $val = trim($val);
                if ($val === '') continue;
                $stmtS->execute([$uid, $val, $order++]);
            }

            // Reset & simpan ulang media sosial tambahan
            $pdo->prepare("DELETE FROM socials WHERE user_id = ?")->execute([$uid]);
            $socPlat = $_POST['social_platform'] ?? [];
            $socVal  = $_POST['social_value'] ?? [];
            $stmtSo = $pdo->prepare("INSERT INTO socials (user_id, platform, value) VALUES (?,?,?)");
            foreach ($socPlat as $i => $val) {
                $val = trim($val);
                $v2 = trim($socVal[$i] ?? '');
                if ($val === '' || $v2 === '') continue;
                $stmtSo->execute([$uid, $val, $v2]);
            }

            $pdo->commit();
            $success = 'Data CV berhasil disimpan.';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
}

// Ambil data terbaru
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

$education = $pdo->prepare("SELECT * FROM education WHERE user_id = ? ORDER BY sort_order");
$education->execute([$uid]); $education = $education->fetchAll();

$experience = $pdo->prepare("SELECT * FROM experience WHERE user_id = ? ORDER BY sort_order");
$experience->execute([$uid]); $experience = $experience->fetchAll();

$skills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY sort_order");
$skills->execute([$uid]); $skills = $skills->fetchAll();

$socials = $pdo->prepare("SELECT * FROM socials WHERE user_id = ?");
$socials->execute([$uid]); $socials = $socials->fetchAll();

$cvUrl = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/' . $user['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Saya - Aplikasi CV</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="topbar">
    <div class="brand">📄 Aplikasi CV</div>
    <nav>
        <a href="<?= e($user['username']) ?>" target="_blank">Lihat CV Saya</a>
        <a href="index.php">CV Default</a>
        <a href="logout.php">Logout</a>
    </nav>
</div>
<div class="admin-main" style="max-width:900px;margin:0 auto;">
    <div class="admin-header">
        <h1>Dashboard: <?= e($user['full_name'] ?: $user['username']) ?></h1>
    </div>

    <div class="alert alert-info">
        Alamat CV publik Anda: <a href="<?= e($user['username']) ?>" target="_blank"><?= e($cvUrl) ?></a>
        <?php if ($user['is_default']): ?> &nbsp;<span class="badge badge-default">Sedang jadi CV Default</span><?php endif; ?>
    </div>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="card">
            <h3>Profil</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?= e($user['full_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Headline (contoh: Mahasiswa)</label>
                    <input type="text" name="headline" value="<?= e($user['headline']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Telepon</label>
                    <input type="text" name="phone" value="<?= e($user['phone']) ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($user['email']) ?>">
                </div>
                <div class="form-group">
                    <label>Instagram</label>
                    <input type="text" name="instagram" value="<?= e($user['instagram']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Foto Profil (JPG/PNG, maks 2MB, opsional)</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png">
            </div>
        </div>

        <div class="card">
            <h3>Data Pribadi</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" name="birth_place" value="<?= e($user['birth_place']) ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="<?= e($user['birth_date']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="gender">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" <?= $user['gender'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= $user['gender'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <input type="text" name="marital_status" value="<?= e($user['marital_status']) ?>" placeholder="Belum Menikah">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="address" value="<?= e($user['address']) ?>">
            </div>
            <div class="form-group">
                <label>Tentang Saya</label>
                <textarea name="about_me" rows="5"><?= e($user['about_me']) ?></textarea>
            </div>
        </div>

        <div class="card">
            <h3>Keahlian</h3>
            <div id="skill-rows">
                <?php if ($skills): foreach ($skills as $s): ?>
                    <div class="dyn-row">
                        <input type="text" name="skill_name[]" value="<?= e($s['skill_name']) ?>" placeholder="Nama keahlian">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endforeach; else: ?>
                    <div class="dyn-row">
                        <input type="text" name="skill_name[]" placeholder="Nama keahlian">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="add-btn" onclick="addRow('skill-rows', skillRowHtml())">+ Tambah Keahlian</button>
        </div>

        <div class="card">
            <h3>Riwayat Pendidikan</h3>
            <div id="edu-rows">
                <?php if ($education): foreach ($education as $edu): ?>
                    <div class="dyn-row">
                        <input type="text" name="edu_year_start[]" value="<?= e($edu['year_start']) ?>" placeholder="Tahun mulai" style="max-width:110px;">
                        <input type="text" name="edu_year_end[]" value="<?= e($edu['year_end']) ?>" placeholder="Tahun selesai" style="max-width:110px;">
                        <input type="text" name="edu_institution[]" value="<?= e($edu['institution']) ?>" placeholder="Nama sekolah/institusi">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endforeach; else: ?>
                    <div class="dyn-row">
                        <input type="text" name="edu_year_start[]" placeholder="Tahun mulai" style="max-width:110px;">
                        <input type="text" name="edu_year_end[]" placeholder="Tahun selesai" style="max-width:110px;">
                        <input type="text" name="edu_institution[]" placeholder="Nama sekolah/institusi">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="add-btn" onclick="addRow('edu-rows', eduRowHtml())">+ Tambah Pendidikan</button>
        </div>

        <div class="card">
            <h3>Pengalaman Kerja</h3>
            <div id="exp-rows">
                <?php if ($experience): foreach ($experience as $exp): ?>
                    <div class="dyn-row">
                        <input type="text" name="exp_year_start[]" value="<?= e($exp['year_start']) ?>" placeholder="Tahun mulai" style="max-width:110px;">
                        <input type="text" name="exp_year_end[]" value="<?= e($exp['year_end']) ?>" placeholder="Tahun selesai" style="max-width:110px;">
                        <input type="text" name="exp_place[]" value="<?= e($exp['place']) ?>" placeholder="Nama perusahaan/tempat">
                        <input type="text" name="exp_position[]" value="<?= e($exp['position']) ?>" placeholder="Posisi/jabatan">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endforeach; else: ?>
                    <div class="dyn-row">
                        <input type="text" name="exp_year_start[]" placeholder="Tahun mulai" style="max-width:110px;">
                        <input type="text" name="exp_year_end[]" placeholder="Tahun selesai" style="max-width:110px;">
                        <input type="text" name="exp_place[]" placeholder="Nama perusahaan/tempat">
                        <input type="text" name="exp_position[]" placeholder="Posisi/jabatan">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="add-btn" onclick="addRow('exp-rows', expRowHtml())">+ Tambah Pengalaman</button>
        </div>

        <div class="card">
            <h3>Media Sosial Tambahan</h3>
            <div id="soc-rows">
                <?php if ($socials): foreach ($socials as $soc): ?>
                    <div class="dyn-row">
                        <input type="text" name="social_platform[]" value="<?= e($soc['platform']) ?>" placeholder="Platform (mis. TikTok)" style="max-width:180px;">
                        <input type="text" name="social_value[]" value="<?= e($soc['value']) ?>" placeholder="Username/link">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endforeach; else: ?>
                    <div class="dyn-row">
                        <input type="text" name="social_platform[]" placeholder="Platform (mis. TikTok)" style="max-width:180px;">
                        <input type="text" name="social_value[]" placeholder="Username/link">
                        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="add-btn" onclick="addRow('soc-rows', socRowHtml())">+ Tambah Media Sosial</button>
        </div>

        <button type="submit" class="btn">💾 Simpan Perubahan</button>
    </form>
</div>

<script>
function addRow(containerId, html) {
    const div = document.createElement('div');
    div.innerHTML = html;
    document.getElementById(containerId).appendChild(div.firstElementChild);
}
function skillRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="skill_name[]" placeholder="Nama keahlian">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
function eduRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="edu_year_start[]" placeholder="Tahun mulai" style="max-width:110px;">
        <input type="text" name="edu_year_end[]" placeholder="Tahun selesai" style="max-width:110px;">
        <input type="text" name="edu_institution[]" placeholder="Nama sekolah/institusi">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
function expRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="exp_year_start[]" placeholder="Tahun mulai" style="max-width:110px;">
        <input type="text" name="exp_year_end[]" placeholder="Tahun selesai" style="max-width:110px;">
        <input type="text" name="exp_place[]" placeholder="Nama perusahaan/tempat">
        <input type="text" name="exp_position[]" placeholder="Posisi/jabatan">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
function socRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="social_platform[]" placeholder="Platform (mis. TikTok)" style="max-width:180px;">
        <input type="text" name="social_value[]" placeholder="Username/link">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
</script>
</body>
</html>
