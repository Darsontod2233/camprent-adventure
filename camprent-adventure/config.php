<?php
// ==========================================
// CONFIG DATABASE UTUH (config.php)
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "camprent_db"; // Pastikan nama database Anda sesuai di phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// ==========================================
// INTEGRASI BYPASS SESI SMART AUTOMATIC
// ==========================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// JIKA YANG MASUK BUKAN ADMIN (PENGUNJUNG BIASA / CLIENT)
if (!isset($_SESSION['admin_logged_in'])) {
    
    // Jika belum memiliki ID Pembeli, berikan ID Bayangan '1' secara otomatis tanpa login
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['user_id'] = 1; // Menetapkan ID client default bawaan sistem
        $_SESSION['nama_user'] = "Pelanggan VIP";
    }

} else {
    
    // JIKA YANG MASUK ADALAH ADMIN, HAPUS/AMANKAN FITUR KERANJANG AGAR TIDAK MUNCUL
    if (isset($_SESSION['user_id'])) {
        unset($_SESSION['user_id']);
        unset($_SESSION['nama_user']);
    }
}
?>