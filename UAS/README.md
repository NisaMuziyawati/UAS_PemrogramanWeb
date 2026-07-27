# Aplikasi CV Multi User (Front End + Back End + Admin Panel)

Aplikasi CV berbasis PHP native + MySQL, dengan 3 sisi akses:

1. **Admin** → `http://localhost/UAS/Admin/login.php` — kelola semua user & tentukan CV default.
2. **User** → `http://localhost/UAS/login.php` — daftar/login, lalu isi & edit CV sendiri lewat dashboard.
3. **Publik** → `http://localhost/UAS/nisa_muziyawati` — menampilkan CV milik username tertentu (tanpa perlu login).
4. **Default** → `http://localhost/UAS/` — menampilkan CV default yang dipilih Admin.

## Struktur Folder

```
UAS/
├── Admin/                  → panel admin (login, dashboard, kelola user, edit CV user)
│   └── includes/           → header/footer khusus admin
├── assets/
│   ├── css/                → style.css (publik/auth) & admin.css (panel admin)
│   └── img/                → tempat upload foto profil
├── config/
│   ├── db.php               → koneksi database (PDO)
│   └── functions.php        → helper: session, auth, escaping, format tanggal
├── includes/
│   └── cv_view.php          → template tampilan CV (dipakai index.php & cv.php)
├── database.sql             → skema database (tabel users, education, experience, skills, socials)
├── install.php               → seed akun admin + akun contoh (Nisa Muziyawati) — jalankan sekali
├── index.php                 → menampilkan CV default
├── cv.php                    → menampilkan CV berdasarkan ?username= (dipanggil lewat .htaccess)
├── login.php / register.php / logout.php   → autentikasi user biasa
├── dashboard.php             → user mengisi/mengedit CV miliknya sendiri
└── .htaccess                 → rewrite /project_cv/username → cv.php?username=username
```

## Cara Instalasi (XAMPP / Laragon / sejenisnya)

1. Salin folder `UAS` ke folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Aktifkan **Apache** dan **MySQL** dari control panel.
3. Pastikan module `mod_rewrite` Apache aktif (default sudah aktif di XAMPP) agar URL
   `http://localhost/UAS/nisa_muziyawati` berfungsi.
4. Buka **phpMyAdmin**, lalu import file `database.sql` (ini akan membuat database `db_cv`
   beserta seluruh tabel).
5. Buka `http://localhost/UAS/install.php` di browser satu kali. Script ini akan membuat:
   - Akun **admin** → username: `admin`, password: `admin123`
   - Akun **user contoh** → username: `nisa_muziyawati`, password: `nisa123`
     (datanya sudah diisi sesuai CV yang diberikan, dan otomatis dijadikan **CV default**)
6. Setelah proses install selesai, sebaiknya hapus/rename `install.php` agar tidak dijalankan ulang.
7. Cek konfigurasi database di `config/db.php` jika user/password MySQL Anda berbeda dari default XAMPP
   (`root` tanpa password).

## Alur Penggunaan

- **User baru** mendaftar lewat `register.php`, login, lalu mengisi profil, data pribadi, keahlian,
  riwayat pendidikan, pengalaman kerja, dan media sosial lewat `dashboard.php`. Data otomatis tampil
  di `http://localhost/UAS/<username>`.
- **Admin** login lewat `Admin/login.php`, dapat melihat semua user (`Admin/users.php`), mengedit CV
  siapa pun (`Admin/edit_user.php`), mengaktifkan/menonaktifkan akun, menghapus user, dan yang
  terpenting: menentukan **satu user** sebagai CV yang tampil di halaman utama (`index.php`) lewat
  tombol "Jadikan Default".
- Jika belum ada CV default yang diatur Admin, halaman utama akan menampilkan pesan informasi
  (bukan error).

## Keamanan yang Sudah Diterapkan

- Password di-hash dengan `password_hash()` (bcrypt), diverifikasi dengan `password_verify()`.
- Semua query database memakai **prepared statement** (PDO) untuk mencegah SQL Injection.
- Semua output ke HTML melewati fungsi `e()` (escaping) untuk mencegah XSS.
- Validasi peran (`role`) memisahkan sesi Admin dan sesi User meski memakai tabel yang sama.
- Upload foto dibatasi tipe file (JPG/PNG) dan ukuran maksimal 2MB.

## Catatan Pengembangan Lanjutan (opsional)

- Bisa ditambahkan fitur export CV ke PDF (misalnya pakai library seperti DomPDF).
- Bisa ditambahkan tema/template CV yang bisa dipilih user.
- Bisa ditambahkan log aktivitas admin.
