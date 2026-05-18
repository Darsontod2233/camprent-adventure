<?php
// ==========================================
// JUDUL: PROSES MANAJEMEN KERANJANG BELANJA (keranjang_proses.php)
// ==========================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// PROTEKSI AMAN: Jika Admin mencoba mengakses proses ini, batalkan otomatis
if (isset($_SESSION['admin_logged_in'])) {
    echo "<script>alert('Akses Ditolak: Akun Admin tidak diperbolehkan menggunakan fitur keranjang.'); window.location='produk.php';</script>";
    exit;
}

// ==========================================
// PROSES 1: TAMBAH PRODUK KE KERANJANG
// ==========================================
if (isset($_POST['add_to_cart'])) {
    $id_produk = intval($_POST['id_produk']);
    
    $jumlah = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 1;
    if ($jumlah < 1) {
        $jumlah = 1;
    }
    
    $id_user_aktif = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; 
    $_SESSION['user_id'] = $id_user_aktif;

    $cek_keranjang = mysqli_query($conn, "SELECT * FROM keranjang WHERE id_client = '$id_user_aktif' AND id_produk = '$id_produk'");
    
    if (mysqli_num_rows($cek_keranjang) > 0) {
        $query_update = "UPDATE keranjang SET jumlah = jumlah + $jumlah WHERE id_client = '$id_user_aktif' AND id_produk = '$id_produk'";
        $eksekusi = mysqli_query($conn, $query_update);
    } else {
        $query_insert = "INSERT INTO keranjang (id_client, id_produk, jumlah) VALUES ('$id_user_aktif', '$id_produk', '$jumlah')";
        $eksekusi = mysqli_query($conn, $query_insert);
    }

    if ($eksekusi) {
        echo "<script>alert('Sukses! Berhasil memasukkan " . $jumlah . " unit ke keranjang.'); window.location='produk.php';</script>";
    } else {
        echo "<script>alert('Gagal memasukkan produk ke keranjang.'); window.location='produk.php';</script>";
    }
    exit;
} 

// ==========================================
// PROSES 2: SOLUSI ANTI STUCK - HAPUS BERDASARKAN ID PRODUK
// ==========================================
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus_produk' && isset($_GET['id_prod'])) {
    $id_prod_hapus = intval($_GET['id_prod']);
    $id_user_aktif = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

    // Menghapus data keranjang langsung mencocokkan id_produk & id_client pembeli
    $query_hapus = "DELETE FROM keranjang WHERE id_produk = '$id_prod_hapus' AND id_client = '$id_user_aktif'";
    $eksekusi_hapus = mysqli_query($conn, $query_hapus);

    if ($eksekusi_hapus) {
        echo "<script>alert('Item berhasil dihapus dari keranjang belanja.'); window.location='keranjang.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus item dari database.'); window.location='keranjang.php';</script>";
    }
    exit;
}

// Jika file diakses ilegal tanpa menekan tombol
header("Location: produk.php");
exit;
?>