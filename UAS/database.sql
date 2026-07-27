-- =========================================================
-- Database: db_cv
-- Aplikasi CV Multi User (Front End + Back End + Admin Panel)
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_cv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_cv;

-- Tabel akun (dipakai untuk login admin & user, sekaligus data profil CV)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    full_name VARCHAR(100) DEFAULT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    headline VARCHAR(100) DEFAULT 'Mahasiswa',
    phone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    instagram VARCHAR(50) DEFAULT NULL,
    birth_place VARCHAR(50) DEFAULT NULL,
    birth_date DATE DEFAULT NULL,
    gender ENUM('Laki-laki','Perempuan') DEFAULT NULL,
    marital_status VARCHAR(30) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    about_me TEXT DEFAULT NULL,
    is_default TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Riwayat pendidikan (relasi 1 user -> banyak baris)
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    year_start VARCHAR(10) DEFAULT NULL,
    year_end VARCHAR(10) DEFAULT NULL,
    institution VARCHAR(150) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Pengalaman kerja / organisasi
CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    year_start VARCHAR(10) DEFAULT NULL,
    year_end VARCHAR(10) DEFAULT NULL,
    place VARCHAR(150) NOT NULL,
    position VARCHAR(100) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Keahlian / skill
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Media sosial tambahan (opsional, selain instagram)
CREATE TABLE IF NOT EXISTS socials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    platform VARCHAR(50) NOT NULL,
    value VARCHAR(150) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Catatan:
-- Data admin & user contoh (termasuk data CV Nisa Muziyawati) TIDAK di-insert lewat file ini,
-- melainkan lewat install.php agar password otomatis di-hash dengan password_hash() PHP
-- (lebih aman & pasti kompatibel dengan password_verify()).
