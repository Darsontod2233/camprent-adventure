<?php
// ==========================================
// JUDUL: HALAMAN FORM PEMESANAN / CHECKOUT (checkout.php)
// ==========================================
include 'config.php';
include 'header.php';

// Validasi jika halaman diakses tanpa memilih produk dari keranjang
if (!isset($_POST['pilih_item']) || empty($_POST['pilih_item'])) {
    echo "<script>alert('Silakan pilih minimal 1 produk dari keranjang Anda untuk disewa!'); window.location='keranjang.php';</script>";
    exit;
}

$items_terpilih = $_POST['pilih_item'];
$id_user_aktif = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
?>

<div style="background-color: #f0f3f0; min-height: 90vh; padding: 40px 0;">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4 max-width-md mx-auto" style="max-width: 700px;">
            <h3 class="serif-title fw-bold mb-3 text-dark"><i class="fa-solid fa-file-invoice-dollar text-success me-2"></i>Formulir Data Penyewaan</h3>
            <p class="text-muted small mb-4">Silakan lengkapi data penyewaan Anda di bawah ini untuk memproses pesanan.</p>

            <form action="checkout_proses.php" method="POST">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Nama Lengkap</label>
                        <input type="text" name="nama_penyewa" class="form-control" value="<?= isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'Pelanggan VIP'; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Nomor WhatsApp Hf</label>
                        <input type="text" name="telepon" class="form-control" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Durasi Sewa (Hari)</label>
                        <input type="number" name="durasi" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Alamat Lengkap Pengiriman</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Tuliskan alamat pengantaran alat camping..." required></textarea>
                    </div>
                </div>

                <?php foreach($items_terpilih as $id_prod): ?>
                    <input type="hidden" name="produk_order[]" value="<?= $id_prod; ?>">
                <?php endforeach; ?>

                <hr class="my-4">
                
                <div class="d-flex justify-content-between gap-2">
                    <a href="keranjang.php" class="btn btn-outline-secondary btn-sm px-4 rounded-pill">Kembali</a>
                    <button type="submit" name="proses_booking" class="btn btn-gold btn-sm px-4 rounded-pill text-uppercase">Konfirmasi Sewa Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>