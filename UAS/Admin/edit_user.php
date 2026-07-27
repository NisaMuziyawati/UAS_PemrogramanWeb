<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    redirect('users.php');
}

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
    $is_active      = isset($_POST['is_active']) ? 1 : 0;
    $new_password   = $_POST['new_password'] ?? '';

    $pdo->beginTransaction();
    try {
        if ($new_password !== '') {
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, headline=?, phone=?, email=?, instagram=?,
                birth_place=?, birth_date=?, gender=?, marital_status=?, address=?, about_me=?, is_active=?, password=? WHERE id=?");
            $stmt->execute([$full_name, $headline, $phone, $email, $instagram, $birth_place, $birth_date,
                $gender, $marital_status, $address, $about_me, $is_active, password_hash($new_password, PASSWORD_DEFAULT), $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, headline=?, phone=?, email=?, instagram=?,
                birth_place=?, birth_date=?, gender=?, marital_status=?, address=?, about_me=?, is_active=? WHERE id=?");
            $stmt->execute([$full_name, $headline, $phone, $email, $instagram, $birth_place, $birth_date,
                $gender, $marital_status, $address, $about_me, $is_active, $id]);
        }

        $pdo->prepare("DELETE FROM education WHERE user_id = ?")->execute([$id]);
        $ys = $_POST['edu_year_start'] ?? []; $ye = $_POST['edu_year_end'] ?? []; $inst = $_POST['edu_institution'] ?? [];
        $stmtE = $pdo->prepare("INSERT INTO education (user_id, year_start, year_end, institution, sort_order) VALUES (?,?,?,?,?)");
        $order = 0;
        foreach ($inst as $i => $val) {
            $val = trim($val);
            if ($val === '') continue;
            $stmtE->execute([$id, trim($ys[$i] ?? ''), trim($ye[$i] ?? ''), $val, $order++]);
        }

        $pdo->prepare("DELETE FROM experience WHERE user_id = ?")->execute([$id]);
        $eys = $_POST['exp_year_start'] ?? []; $eye = $_POST['exp_year_end'] ?? [];
        $place = $_POST['exp_place'] ?? []; $pos = $_POST['exp_position'] ?? [];
        $stmtX = $pdo->prepare("INSERT INTO experience (user_id, year_start, year_end, place, position, sort_order) VALUES (?,?,?,?,?,?)");
        $order = 0;
        foreach ($place as $i => $val) {
            $val = trim($val);
            if ($val === '') continue;
            $stmtX->execute([$id, trim($eys[$i] ?? ''), trim($eye[$i] ?? ''), $val, trim($pos[$i] ?? ''), $order++]);
        }

        $pdo->prepare("DELETE FROM skills WHERE user_id = ?")->execute([$id]);
        $skillNames = $_POST['skill_name'] ?? [];
        $stmtS = $pdo->prepare("INSERT INTO skills (user_id, skill_name, sort_order) VALUES (?,?,?)");
        $order = 0;
        foreach ($skillNames as $val) {
            $val = trim($val);
            if ($val === '') continue;
            $stmtS->execute([$id, $val, $order++]);
        }

        $pdo->commit();
        $success = 'Data user berhasil disimpan.';

        // refresh data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Gagal menyimpan: ' . $e->getMessage();
    }
}

$education = $pdo->prepare("SELECT * FROM education WHERE user_id = ? ORDER BY sort_order");
$education->execute([$id]); $education = $education->fetchAll();

$experience = $pdo->prepare("SELECT * FROM experience WHERE user_id = ? ORDER BY sort_order");
$experience->execute([$id]); $experience = $experience->fetchAll();

$skills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY sort_order");
$skills->execute([$id]); $skills = $skills->fetchAll();

$pageTitle = 'Edit User: ' . $user['username'];
$activeMenu = 'users';
require __DIR__ . '/includes/header.php';
?>
<div class="admin-header">
    <h1>Edit CV: <?= e($user['full_name'] ?: $user['username']) ?></h1>
    <a href="users.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post">
    <div class="card">
        <h3>Akun</h3>
        <div class="form-row">
            <div class="form-group"><label>Username</label><input type="text" value="<?= e($user['username']) ?>" disabled></div>
            <div class="form-group"><label>Reset Password (kosongkan jika tidak ganti)</label><input type="password" name="new_password" placeholder="Password baru"></div>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="is_active" value="1" <?= $user['is_active'] ? 'checked' : '' ?> style="width:auto;"> Akun Aktif</label>
        </div>
    </div>

    <div class="card">
        <h3>Profil</h3>
        <div class="form-row">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
            <div class="form-group"><label>Headline</label><input type="text" name="headline" value="<?= e($user['headline']) ?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Telepon</label><input type="text" name="phone" value="<?= e($user['phone']) ?>"></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($user['email']) ?>"></div>
            <div class="form-group"><label>Instagram</label><input type="text" name="instagram" value="<?= e($user['instagram']) ?>"></div>
        </div>
    </div>

    <div class="card">
        <h3>Data Pribadi</h3>
        <div class="form-row">
            <div class="form-group"><label>Tempat Lahir</label><input type="text" name="birth_place" value="<?= e($user['birth_place']) ?>"></div>
            <div class="form-group"><label>Tanggal Lahir</label><input type="date" name="birth_date" value="<?= e($user['birth_date']) ?>"></div>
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
            <div class="form-group"><label>Status</label><input type="text" name="marital_status" value="<?= e($user['marital_status']) ?>"></div>
        </div>
        <div class="form-group"><label>Alamat</label><input type="text" name="address" value="<?= e($user['address']) ?>"></div>
        <div class="form-group"><label>Tentang</label><textarea name="about_me" rows="4"><?= e($user['about_me']) ?></textarea></div>
    </div>

    <div class="card">
        <h3>Keahlian</h3>
        <div id="skill-rows">
            <?php foreach ($skills as $s): ?>
            <div class="dyn-row">
                <input type="text" name="skill_name[]" value="<?= e($s['skill_name']) ?>">
                <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="add-btn" onclick="addRow('skill-rows', skillRowHtml())">+ Tambah</button>
    </div>

    <div class="card">
        <h3>Pendidikan</h3>
        <div id="edu-rows">
            <?php foreach ($education as $edu): ?>
            <div class="dyn-row">
                <input type="text" name="edu_year_start[]" value="<?= e($edu['year_start']) ?>" style="max-width:100px;">
                <input type="text" name="edu_year_end[]" value="<?= e($edu['year_end']) ?>" style="max-width:100px;">
                <input type="text" name="edu_institution[]" value="<?= e($edu['institution']) ?>">
                <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="add-btn" onclick="addRow('edu-rows', eduRowHtml())">+ Tambah</button>
    </div>

    <div class="card">
        <h3>Pengalaman Kerja</h3>
        <div id="exp-rows">
            <?php foreach ($experience as $exp): ?>
            <div class="dyn-row">
                <input type="text" name="exp_year_start[]" value="<?= e($exp['year_start']) ?>" style="max-width:100px;">
                <input type="text" name="exp_year_end[]" value="<?= e($exp['year_end']) ?>" style="max-width:100px;">
                <input type="text" name="exp_place[]" value="<?= e($exp['place']) ?>">
                <input type="text" name="exp_position[]" value="<?= e($exp['position']) ?>">
                <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="add-btn" onclick="addRow('exp-rows', expRowHtml())">+ Tambah</button>
    </div>

    <button type="submit" class="btn">💾 Simpan</button>
</form>

<script>
function addRow(containerId, html) {
    const div = document.createElement('div');
    div.innerHTML = html;
    document.getElementById(containerId).appendChild(div.firstElementChild);
}
function skillRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="skill_name[]">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
function eduRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="edu_year_start[]" style="max-width:100px;">
        <input type="text" name="edu_year_end[]" style="max-width:100px;">
        <input type="text" name="edu_institution[]">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
function expRowHtml() {
    return `<div class="dyn-row">
        <input type="text" name="exp_year_start[]" style="max-width:100px;">
        <input type="text" name="exp_year_end[]" style="max-width:100px;">
        <input type="text" name="exp_place[]">
        <input type="text" name="exp_position[]">
        <button type="button" class="rm-btn" onclick="this.parentElement.remove()">Hapus</button>
    </div>`;
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
