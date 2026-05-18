<?php
// ==========================================
// JUDUL: FORMULIR SEWA SMART AUTOMATIC (sewa.php)
// ==========================================
include 'config.php';
include 'header.php';

$id_produk = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT produk.*, kategori.nama_kategori FROM produk 
                              JOIN kategori ON produk.id_kategori = kategori.id_kategori 
                              WHERE produk.id_produk = '$id_produk'");
$prod = mysqli_fetch_assoc($query);

if (!$prod) {
    echo "<script>alert('Alat tidak ditemukan!'); window.location='produk.php';</script>";
    exit;
}

if (isset($_POST['kirim_sewa'])) {
    $nama_penyewa   = mysqli_real_escape_string($conn, $_POST['nama_penyewa']);
    $no_hp          = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $tanggal_mulai  = $_POST['tanggal_mulai'];
    $durasi_hari    = intval($_POST['durasi_hari']);
    $total_bayar    = $prod['harga_per_hari'] * $durasi_hari;
    
    $insert_sql = "INSERT INTO sewa (id_produk, nama_penyewa, no_hp, tanggal_mulai, durasi_hari, total_bayar, status_sewa) 
                   VALUES ('$id_produk', '$nama_penyewa', '$no_hp', '$tanggal_mulai', '$durasi_hari', '$total_bayar', 'Pending')";
    
    if (mysqli_query($conn, $insert_sql)) {
        echo "<script>alert('Pemesanan sukses diajukan! Harap tunggu konfirmasi admin.'); window.location='produk.php';</script>";
        exit;
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 rounded-3 bg-white overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-5 bg-light p-4 border-end d-flex flex-column justify-content-center align-items-center text-center">
                        <?php $src_gambar = (strpos($prod['gambar'], 'http') !== false) ? $prod['gambar'] : 'img/' . $prod['gambar']; ?>
                        <img src="<?= $src_gambar; ?>" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 200px; object-fit: contain;">
                        <span class="badge bg-dark mb-2 text-uppercase"><?= $prod['nama_kategori']; ?></span>
                        <h4 class="serif-title fw-bold text-dark"><?= $prod['nama_produk']; ?></h4>
                        <h5 class="text-success fw-bold">Rp <?= number_format($prod['harga_per_hari'], 0, ',', '.'); ?><span class="text-muted fs-6">/hari</span></h5>
                    </div>
                    
                    <div class="col-md-7 p-4 p-md-5">
                        <h3 class="serif-title mb-4 text-dark"><i class="fa-solid fa-file-signature text-warning me-2"></i> Formulir Sewa Alat</h3>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Nama Lengkap Anda</label>
                                <input type="text" class="form-control" name="nama_penyewa" placeholder="Masukkan nama sesuai KTP" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Nomor WhatsApp Aktif</label>
                                <input type="tel" class="form-control" name="no_hp" placeholder="Contoh: 0812345678" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label small fw-bold text-muted">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" min="<?= date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label small fw-bold text-muted">Durasi Sewa (Hari)</label>
                                    <input type="number" class="form-control" id="durasi_hari" name="durasi_hari" min="1" placeholder="Hari" required>
                                </div>
                            </div>
                            
                            <div class="p-3 rounded-3 bg-light my-4 border">
                                <span class="text-muted small d-block mb-1">Estimasi Total Pembayaran:</span>
                                <h3 class="text-success fw-bold mb-0" id="live_total">Rp 0</h3>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" name="kirim_sewa" class="btn btn-gold w-100 py-2.5 text-uppercase fw-bold">Kirim Pengajuan Sewa</button>
                                <a href="produk.php" class="btn btn-outline-secondary px-4 py-2.5 text-uppercase">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('durasi_hari').addEventListener('input', function() {
    var hargaPerHari = <?= $prod['harga_per_hari']; ?>;
    var durasi = parseInt(this.value) || 0;
    var total = hargaPerHari * durasi;
    
    // Format mata uang Rupiah
    var formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });
    
    document.getElementById('live_total').innerText = formatter.format(total).replace("IDR", "Rp");
});
</script>

<?php include 'footer.php'; ?>