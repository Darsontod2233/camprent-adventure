<?php
// ==========================================
// JUDUL: HALAMAN KERANJANG BELANJA PREMIUM (keranjang.php)
// ==========================================
include 'config.php';
include 'header.php';

// Mengambil ID user aktif (Mengikuti sistem bypass otomatis)
$id_user_aktif = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

// Query mengambil data keranjang milik user beserta detail produknya
$query = "SELECT keranjang.*, produk.id_produk, produk.nama_produk, produk.gambar, produk.harga_per_hari, kategori.nama_kategori 
          FROM keranjang 
          JOIN produk ON keranjang.id_produk = produk.id_produk 
          JOIN kategori ON produk.id_kategori = kategori.id_kategori
          WHERE keranjang.id_client = '$id_user_aktif'";
$result = mysqli_query($conn, $query);
?>

<div style="background-color: #f0f3f0; min-height: 90vh; padding: 40px 0;">
    <div class="container">
        
        <h2 class="serif-title fw-bold mb-4 text-dark">
            <i class="fa-solid fa-basket-shopping text-success me-2"></i>Keranjang Belanja Anda
        </h2>

        <form action="checkout.php" method="POST" id="formKeranjang">
            <div class="row g-4">
                
                <div class="col-lg-8">
                    <?php if (mysqli_num_rows($result) == 0) : ?>
                        <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-5">
                            <div class="card-body">
                                <i class="fa-solid fa-cart-flat-bed fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted fw-bold">Keranjang Anda masih kosong</h5>
                                <p class="text-secondary small mb-4">Yuk, jelajahi katalog kami dan pilih alat camping terbaik Anda.</p>
                                <a href="produk.php" class="btn btn-gold btn-sm px-4 py-2 rounded-pill text-uppercase">Lihat Katalog</a>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="d-flex flex-column gap-3">
                            <?php 
                            while ($row = mysqli_fetch_assoc($result)) : 
                                $src_gambar = (strpos($row['gambar'], 'http') !== false) ? $row['gambar'] : 'img/' . $row['gambar'];
                                $subtotal = $row['harga_per_hari'] * $row['jumlah'];
                            ?>
                                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden style-item-keranjang">
                                    <div class="card-body p-3">
                                        <div class="row align-items-center g-3">
                                            
                                            <div class="col-1 text-center">
                                                <input type="checkbox" name="pilih_item[]" value="<?= $row['id_produk']; ?>" class="form-check-input checkbox-produk" data-harga="<?= $row['harga_per_hari']; ?>" data-jumlah="<?= $row['jumlah']; ?>" style="width: 22px; height: 22px; cursor: pointer; border: 2px solid #ced4da;">
                                            </div>

                                            <div class="col-md-2 col-3 text-center">
                                                <div class="bg-light rounded-3 p-2" style="height: 80px; display: flex; align-items: center; justify-content: center;">
                                                    <img src="<?= $src_gambar; ?>" class="img-fluid" alt="<?= $row['nama_produk']; ?>" style="max-height: 100%; object-fit: contain;">
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 col-8">
                                                <span class="badge bg-dark text-uppercase mb-1" style="font-size: 0.6rem; letter-spacing: 0.5px;"><?= $row['nama_kategori']; ?></span>
                                                <h6 class="fw-bold mb-1 text-dark text-truncate"><?= $row['nama_produk']; ?></h6>
                                                <small class="text-success fw-bold d-block">Rp <?= number_format($row['harga_per_hari'], 0, ',', '.'); ?> <span class="text-muted fw-normal">/ hari</span></small>
                                            </div>
                                            
                                            <div class="col-md-2 col-4 text-center">
                                                <small class="text-muted d-block" style="font-size: 0.7rem;">Jumlah</small>
                                                <span class="badge bg-light text-dark border px-3 py-1.5 rounded fw-bold" style="font-size: 0.85rem;"><?= $row['jumlah']; ?> Unit</span>
                                            </div>

                                            <div class="col-md-2 col-5 text-end text-md-center">
                                                <small class="text-muted d-block" style="font-size: 0.7rem;">Subtotal</small>
                                                <span class="fw-bold text-dark" style="font-size: 0.95rem;">Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                                            </div>

                                            <div class="col-md-1 col-3 text-end">
                                                <a href="keranjang_proses.php?aksi=hapus_produk&id_prod=<?= $row['id_produk']; ?>" class="btn btn-sm btn-outline-danger btn-hapus-custom rounded-3" onclick="return confirm('Apakah Anda yakin ingin menghapus <?= $row['nama_produk']; ?> dari keranjang?');">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (mysqli_num_rows($result) > 0) : ?>
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-2">
                            <div class="card-body">
                                <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">Ringkasan Sewa</h5>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Pilihan Produk:</span>
                                    <span class="fw-bold text-dark small" id="totalTerpilih">0 Produk</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Total Tarif (1 Hari):</span>
                                    <span class="fw-bold text-dark small" id="tarifTerpilih">Rp 0</span>
                                </div>
                                
                                <div class="d-flex justify-content-between border-top pt-3 mt-3 align-items-center">
                                    <h6 class="fw-bold text-dark mb-0">Estimasi Total</h6>
                                    <h5 class="text-success fw-bold mb-0" id="estimasiTotal">Rp 0</h5>
                                </div>
                                
                                <div id="alertCentang" class="alert alert-warning small p-2 mt-3 mb-0 rounded-3">
                                    <i class="fa-solid fa-circle-info me-1"></i> Centang produk pilihan Anda di sebelah kiri untuk mengaktifkan tombol sewa.
                                </div>
                                
                                <hr class="my-3">
                                
                                <button type="submit" id="btnCheckout" class="btn btn-secondary btn-sm w-100 py-2.5 rounded-3 text-uppercase fw-bold tracking-wider fs-6" disabled>
                                    Lanjutkan Sewa <i class="fa-solid fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </form>

    </div>
</div>

<style>
    .style-item-keranjang { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .style-item-keranjang:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    .btn-hapus-custom { padding: 8px 11px !important; transition: all 0.2s ease; }
    .btn-hapus-custom:hover { background-color: #dc3545 !important; color: white !important; transform: scale(1.1); }
    .form-check-input:checked { background-color: #d4af37 !important; border-color: #d4af37 !important; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll(".checkbox-produk");
    const totalTerpilihText = document.getElementById("totalTerpilih");
    const tarifTerpilihText = document.getElementById("tarifTerpilih");
    const estimasiTotalText = document.getElementById("estimasiTotal");
    const btnCheckout = document.getElementById("btnCheckout");
    const alertCentang = document.getElementById("alertCentang");

    function hitungUlang() {
        let totalProduk = 0;
        let totalHarga = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                totalProduk++;
                let harga = parseInt(cb.getAttribute("data-harga"));
                let jumlah = parseInt(cb.getAttribute("data-jumlah"));
                totalHarga += (harga * jumlah);
            }
        });

        // Update Teks Ringkasan Belanja
        totalTerpilihText.innerText = totalProduk + " Produk";
        
        let formatHarga = "Rp " + totalHarga.toLocaleString('id-ID');
        tarifTerpilihText.innerText = formatHarga;
        estimasiTotalText.innerText = formatHarga;

        // Kontrol Tombol Lanjutkan Sewa & Alert
        if (totalProduk > 0) {
            btnCheckout.removeAttribute("disabled");
            btnCheckout.classList.remove("btn-secondary");
            btnCheckout.classList.add("btn-gold"); // Berubah jadi emas premium saat siap diklik
            alertCentang.classList.add("d-none"); // Sembunyikan notifikasi instruksi
        } else {
            btnCheckout.setAttribute("disabled", "true");
            btnCheckout.classList.remove("btn-gold");
            btnCheckout.classList.add("btn-secondary");
            alertCentang.classList.remove("d-none");
        }
    }

    checkboxes.forEach(cb => {
        cb.addEventListener("change", hitungUlang);
    });
});
</script>

<?php include 'footer.php'; ?>