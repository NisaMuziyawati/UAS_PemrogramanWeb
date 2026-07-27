<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Redirect helper */
function redirect(string $url): void {
    header("Location: $url");
    exit;
}

/** Escape output */
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/** Cek apakah user sedang login */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/** Cek apakah yang login adalah admin */
function is_admin(): bool {
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin';
}

/** Wajib login sebagai user biasa, kalau tidak lempar ke login.php */
function require_login(): void {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

/** Wajib login sebagai admin. Dipanggil dari dalam folder Admin/, jadi redirect relatif ke login.php */
function require_admin(): void {
    if (!is_admin()) {
        redirect('login.php');
    }
}

/** Format tanggal Indonesia sederhana, contoh: 6 Mei 2005 */
function format_tanggal(?string $date): string {
    if (empty($date) || $date === '0000-00-00') return '-';
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $ts = strtotime($date);
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
