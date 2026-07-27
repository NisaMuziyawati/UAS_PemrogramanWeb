<?php
/**
 * Koneksi Database (PDO)
 * Sesuaikan DB_HOST, DB_USER, DB_PASS jika perlu (default XAMPP: user root, password kosong)
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_cv');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL sudah aktif dan database "db_cv" sudah dibuat. 
         Jalankan database.sql lalu install.php terlebih dahulu.<br>Detail: ' . htmlspecialchars($e->getMessage()));
}
