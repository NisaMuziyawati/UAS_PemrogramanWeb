<?php
/**
 * Template tampilan CV.
 * Membutuhkan variabel: $user (array), $education (array), $experience (array),
 * $skills (array), $socials (array), $isDefaultView (bool)
 */
$initial = strtoupper(substr($user['full_name'] ?? $user['username'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($user['full_name'] ?: $user['username']) ?> - CV</title>
<link rel="stylesheet" href="<?= $asset_prefix ?? '' ?>assets/css/style.css">
</head>
<body>
<div class="topbar">
    <div class="brand">📄 Aplikasi CV</div>
    <nav>
        <?php if (is_logged_in()): ?>
            <a href="<?= $asset_prefix ?? '' ?>dashboard.php">Dashboard Saya</a>
            <a href="<?= $asset_prefix ?? '' ?>logout.php">Logout</a>
        <?php else: ?>
            <a href="<?= $asset_prefix ?? '' ?>login.php">Login</a>
            <a href="<?= $asset_prefix ?? '' ?>register.php">Daftar</a>
            <a href="<?= $asset_prefix ?? '' ?>Admin/login.php">Admin</a>
        <?php endif; ?>
    </nav>
</div>

<div class="wrapper">
    <?php if (!empty($isDefaultView)): ?>
        <p style="color:#6b7280; font-size:.85rem; margin-bottom:10px;">
            Menampilkan CV default yang ditentukan Admin. Lihat CV user lain lewat
            <code>/UAS/username</code>.
        </p>
    <?php endif; ?>

    <div class="cv-card">
        <div class="cv-hero">
            <?php if (!empty($user['photo'])): ?>
                <img class="cv-photo" src="<?= $asset_prefix ?? '' ?>assets/img/<?= e($user['photo']) ?>" alt="Foto">
            <?php else: ?>
                <div class="cv-photo"><?= e($initial) ?></div>
            <?php endif; ?>
            <div>
                <h1><?= e($user['full_name'] ?: $user['username']) ?></h1>
                <div class="headline"><?= e($user['headline'] ?: 'Mahasiswa') ?></div>
                <div class="cv-contacts">
                    <?php if (!empty($user['phone'])): ?><span>📞 <?= e($user['phone']) ?></span><?php endif; ?>
                    <?php if (!empty($user['email'])): ?><span>✉️ <?= e($user['email']) ?></span><?php endif; ?>
                    <?php if (!empty($user['instagram'])): ?><span>📷 <?= e($user['instagram']) ?></span><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="cv-body">
            <div class="col-left">
                <?php if (!empty($skills)): ?>
                <div class="block">
                    <div class="section-title">Keahlian</div>
                    <div>
                        <?php foreach ($skills as $s): ?>
                            <span class="skill-tag"><?= e($s['skill_name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="block">
                    <div class="section-title">Data Pribadi</div>
                    <dl class="data-list">
                        <dt>Nama</dt><dd><?= e($user['full_name'] ?: $user['username']) ?></dd>
                        <dt>Tempat, Tgl Lahir</dt><dd><?= e($user['birth_place']) ?: '-' ?><?= !empty($user['birth_date']) ? ', ' . format_tanggal($user['birth_date']) : '' ?></dd>
                        <dt>Jenis Kelamin</dt><dd><?= e($user['gender']) ?: '-' ?></dd>
                        <dt>Status</dt><dd><?= e($user['marital_status']) ?: '-' ?></dd>
                        <dt>Alamat</dt><dd><?= e($user['address']) ?: '-' ?></dd>
                    </dl>
                </div>

                <?php if (!empty($socials)): ?>
                <div class="block">
                    <div class="section-title">Media Sosial</div>
                    <div class="socials">
                        <?php foreach ($socials as $soc): ?>
                            <div><?= e($soc['platform']) ?>: <?= e($soc['value']) ?></div>
                        <?php endforeach; ?>
                        <?php if (!empty($user['email'])): ?><div>Email: <?= e($user['email']) ?></div><?php endif; ?>
                        <?php if (!empty($user['phone'])): ?><div>Telepon: <?= e($user['phone']) ?></div><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-right">
                <?php if (!empty($user['about_me'])): ?>
                <div class="block">
                    <div class="section-title">Tentang Saya</div>
                    <p class="about-text"><?= nl2br(e($user['about_me'])) ?></p>
                </div>
                <?php endif; ?>

                <?php if (!empty($education)): ?>
                <div class="block">
                    <div class="section-title">Riwayat Pendidikan</div>
                    <?php foreach ($education as $edu): ?>
                        <div class="timeline-item">
                            <div class="years"><?= e($edu['year_start']) ?> - <?= e($edu['year_end']) ?></div>
                            <div class="title"><?= e($edu['institution']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($experience)): ?>
                <div class="block">
                    <div class="section-title">Pengalaman Kerja</div>
                    <?php foreach ($experience as $exp): ?>
                        <div class="timeline-item">
                            <div class="years"><?= e($exp['year_start']) ?> - <?= e($exp['year_end']) ?></div>
                            <div class="title"><?= e($exp['place']) ?><?= !empty($exp['position']) ? ' — ' . e($exp['position']) : '' ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
