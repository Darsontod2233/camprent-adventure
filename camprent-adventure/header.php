<?php
// ==========================================
// JUDUL: CORE HEADER & ULTIMATE ANIMATION ENGINE (header.php)
// ==========================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Menghitung jumlah item di keranjang secara otomatis jika client login (Sistem Bypass Aktif)
$jumlah_keranjang = 0;
if (isset($_SESSION['user_id'])) {
    $id_user_aktif = $_SESSION['user_id'];
    $res_keranjang = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM keranjang WHERE id_client = '$id_user_aktif'");
    $row_keranjang = mysqli_fetch_assoc($res_keranjang);
    $jumlah_keranjang = $row_keranjang['total'] ? $row_keranjang['total'] : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampRent Adventure - Premium Glamping & Outdoor Gear</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           GLOBAL RE-DESIGN & PALETTE LUXURY
           ========================================== */
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f4f6f4; 
            color: #2c3e2c;
            overflow-x: hidden;
        }
        
        .serif-title { 
            font-family: 'Playfair Display', serif; 
        }

        /* Elevasi Warna Emas Premium */
        :root {
            --premium-gold: #d4af37;
            --dark-forest: #112211;
            --soft-white: #ffffff;
            --shopee-orange: #ee4d2d;
        }

        /* ==========================================
           NAVBAR GLASSMORPHISM STYLE
           ========================================== */
        .navbar-custom {
            background-color: rgba(17, 34, 17, 0.95) !important;
            backdrop-filter: blur(10px); /* Efek blur kaca di belakang navbar */
            border-bottom: 3px solid var(--premium-gold);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.15);
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
        }

        /* Animasi Garis Bawah (Underline Hover) pada Menu Navigasi */
        .nav-link-custom::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--premium-gold);
            transition: width 0.3s ease;
        }

        .nav-link-custom:hover::after {
            width: 100%;
        }

        .nav-link-custom:hover {
            color: var(--premium-gold) !important;
            transform: translateY(-1px);
        }

        /* Badge Shopee Counter */
        .badge-shopee {
            font-size: 0.65rem;
            position: absolute;
            top: -2px;
            right: -5px;
            padding: 3px 6px;
            background-color: var(--shopee-orange) !important;
            color: white !important;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(238, 77, 45, 0.4);
        }

        /* ==========================================
           ADVANCED BUTTONS STYLING
           ========================================== */
        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #bfa030 100%) !important;
            color: var(--dark-forest) !important;
            border: none !important;
            font-weight: 600 !important;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.5);
            background: linear-gradient(135deg, #bfa030 0%, #a38725 100%) !important;
        }

        .btn-outline-danger {
            border: 2px solid #dc3545 !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-danger:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        /* ==========================================
           PREMIUM HERO SECTION (Mempengaruhi index.php)
           ========================================== */
        .hero-section {
            background: linear-gradient(rgba(17, 34, 17, 0.65), rgba(17, 34, 17, 0.8)), 
                        url('https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&q=80&w=1600') no-repeat center center/cover;
            padding: 140px 0;
            color: var(--soft-white);
            border-bottom: 5px solid var(--premium-gold);
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        /* ==========================================
           LUXURY PRODUCT CARDS (Mempengaruhi produk.php)
           ========================================== */
        .file-card-style {
            border-radius: 16px !important;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
            border: 1px solid rgba(0, 0, 0, 0.05) !important;
            background: #ffffff;
        }

        .file-card-style:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(17, 34, 17, 0.12) !important;
        }

        .wadah-foto-produk {
            background: linear-gradient(to bottom, #f9fbf9, #ffffff) !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        }

        /* Input unit qty */
        input[name="jumlah"] {
            border: 1.5px solid #ced4da !important;
            transition: all 0.3s ease;
        }

        input[name="jumlah"]:focus {
            border-color: var(--premium-gold) !important;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25) !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3 navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 serif-title text-white" href="index.php">
            <i class="fa-solid fa-tent text-warning me-2 animate-bounce"></i>CampRent <span style="color: var(--premium-gold);">Adventure</span>
        </a>
        <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="background-color: rgba(255,255,255,0.1); border-radius: 8px;">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <li class="nav-item"><a class="nav-link nav-link-custom" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="produk.php">Katalog Premium</a></li>
                <li class="nav-item"><a class="nav-link nav-link-custom" href="kontak.php">Hubungi Kami</a></li>
                
                <?php if (isset($_SESSION['user_id']) && !isset($_SESSION['admin_logged_in'])): ?>
                    <li class="nav-item position-relative">
                        <a class="nav-link nav-link-custom" href="keranjang.php" style="padding-right: 12px;">
                            <i class="fa-solid fa-cart-shopping text-warning me-1"></i> Keranjang
                            <?php if($jumlah_keranjang > 0): ?>
                                <span class="badge rounded-pill badge-shopee"><?= $jumlah_keranjang; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="riwayat.php">
                            <i class="fa-solid fa-history text-warning me-1"></i> Riwayat Sewa
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['admin_logged_in'])): ?>
                    <li class="nav-item ms-lg-3"><a class="nav-link text-warning fw-bold" href="admin.php"><i class="fa-solid fa-gauge"></i> Admin Panel</a></li>
                    <li class="nav-item"><a class="btn btn-danger btn-sm text-white px-4 py-2 rounded-pill shadow-sm" href="logout.php">Keluar</a></li>
                <?php elseif (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 1): ?>
                    <li class="nav-item ms-lg-3"><a class="btn btn-outline-danger btn-sm px-4 py-2 rounded-pill" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-gold btn-sm px-4 py-2 rounded-pill text-uppercase shadow-sm" href="login.php">
                            <i class="fa-solid fa-lock me-1"></i> Log In
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>