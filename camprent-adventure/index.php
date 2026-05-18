<?php 
// ==========================================
// JUDUL: HALAMAN UTAMA / BERANDA DENGAN WA (index.php)
// ==========================================
include 'config.php';
include 'header.php';
?>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 serif-title mb-3 fw-bold">Jelajahi Alam Bebas<br>Dengan Kenyamanan Bintang Lima</h1>
        <p class="lead mb-4 mx-auto" style="max-width: 600px;">Penyewaan alat outdoor dan camping premium terbaik. Kenyamanan premium di tengah petualangan liar Anda.</p>
        <a href="produk.php" class="btn btn-gold btn-lg px-5 py-3 rounded-pill text-uppercase fs-6">Lihat Katalog Premium</a>
    </div>
</header>

<section class="py-5 bg-white">
    <div class="container text-center my-4">
        <h2 class="serif-title mb-5">Mengapa Memilih CampRent Adventure?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4">
                    <i class="fa-solid fa-gem fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Alat Ultra-Premium</h4>
                    <p class="text-muted">Semua lini produk kami merupakan brand internasional ternama dengan kualitas dan estetika glamping tertinggi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <i class="fa-solid fa-sparkles fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Steril & Higienis</h4>
                    <p class="text-muted">Protokol pembersihan ganda dan sterilisasi ketat sebelum alat sewa diserahkan ke tangan Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <i class="fa-solid fa-truck-ramping fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Layanan Antar-Jemput</h4>
                    <p class="text-muted">Nikmati kemudahan layanan pengiriman langsung ke lokasi camping atau rumah Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="serif-title text-center mb-5">Produk Unggulan Kami</h2>
    <div class="row g-4">
        <?php
        $query = "SELECT produk.*, kategori.nama_kategori FROM produk JOIN kategori ON produk.id_kategori = kategori.id_kategori LIMIT 3";
        $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($result)) {
            $src_gambar = (strpos($row['gambar'], 'http') !== false) ? $row['gambar'] : 'img/' . $row['gambar'];
        ?>
        <div class="col-md-4">
            <div class="card card-luxury h-100">
                <img src="<?= $src_gambar; ?>" class="card-img-top" alt="<?= $row['nama_produk']; ?>" style="height: 240px; object-fit: cover;">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="badge mb-2 align-self-start text-uppercase" style="font-size: 0.75rem; background-color: #112211 !important;"><?= $row['nama_kategori']; ?></span>
                    <h5 class="fw-bold card-title mb-2 text-dark"><?= $row['nama_produk']; ?></h5>
                    <p class="text-muted small flex-grow-1"><?= substr($row['deskripsi'], 0, 100); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div>
                            <span class="text-muted small d-block">Tarif Sewa:</span>
                            <h5 class="text-success fw-bold mb-0">Rp <?= number_format($row['harga_per_hari'], 0, ',', '.'); ?><span class="text-muted fs-6">/hari</span></h5>
                        </div>
                        <a href="sewa.php?id=<?= $row['id_produk']; ?>" class="btn btn-gold btn-sm px-3 py-2 rounded">Sewa Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</section>

<section id="kontak" class="py-5 bg-white border-top">
    <div class="container my-4 text-center">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <i class="fa-brands fa-whatsapp fa-4x text-success mb-3 animate-bounce"></i>
                <h2 class="serif-title mb-3">Konsultasi Petualangan Anda</h2>
                <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
                    Punya pertanyaan mengenai spesifikasi alat glamping, ketersediaan unit pada tanggal tertentu, atau butuh rekomendasi paket camping? Hubungi Concierge Service kami langsung via WhatsApp.
                </p>
                
                <?php
                // SILAKAN GANTI NOMOR DI BAWAH INI
                // Format wajib: gunakan kode negara tanpa spasi/strip. Contoh: 628123456789
                $nomor_whatsapp = "6289618501448"; 
                $pesan_otomatis = urlencode("Halo Admin CampRent Adventure, saya ingin bertanya tentang penyewaan alat camping premium...");
                $link_wa = "https://api.whatsapp.com/send?phone=" . $nomor_whatsapp . "&text=" . $pesan_otomatis;
                ?>
                
                <a href="<?= $link_wa; ?>" target="_blank" class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm text-uppercase fs-6">
                    <i class="fa-brands fa-whatsapp me-2 fs-5"></i> Chat Admin Sekarang
                </a>
                
                <div class="mt-3 text-muted small">
                    <i class="fa-solid fa-clock me-1"></i> Jam Operasional Layanan: 08.00 - 21.00 WIB
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>