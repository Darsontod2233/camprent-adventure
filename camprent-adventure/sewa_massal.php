<?php
// ==========================================
// JUDUL: CONFIG CHECKOUT MASSAL CLIENT (sewa_massal.php)
// ==========================================
include 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['id_keranjang_pilihan'])) {
    echo "<script>alert('Silakan pilih minimal 1 item produk di keranjang!'); window.location='keranjang.php';</script>";
    exit;
}

$id_client = $_SESSION['user_id'];
$array_id_keranjang = $_POST['id_keranjang_pilihan'];
$string_id_keranjang = implode(",", array_map('intval', $array_id_keranjang));

// Mengambil seluruh data item terpilih
$query = mysqli_query($conn, "SELECT keranjang.*, produk.nama_produk, produk.harga_per_hari, produk.id_produk FROM keranjang 
                              JOIN produk ON keranjang.id_produk = produk.id_produk 
                              WHERE keranjang.id_keranjang IN ($string_id_keranjang) AND keranjang.id_client = '$id_client'");

if (isset($_POST['proses_checkout_massal'])) {
    $nama_penyewa  = mysqli_real_escape_string($conn, $_POST['nama_penyewa']);
    $no_hp         = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $durasi_hari   = intval($_POST['durasi_hari']);
    
    // Loop untuk memasukkan setiap jenis barang ke tabel transaksi (sewa) bawaan Anda
    while ($item = mysqli_fetch_assoc($query)) {
        $id_produk   = $item['id_produk'];
        $total_bayar = ($item['harga_per_hari'] * $item['jumlah']) * $durasi_hari;
        
        mysqli_query($conn, "INSERT INTO sewa (id_produk, id_client, nama_penyewa, no_hp, tanggal_mulai, durasi_hari, total_bayar, status_sewa) 
                             VALUES ('$id_produk', '$id_client', '$nama_penyewa', '$no_hp', '$tanggal_mulai', '$durasi_hari', '$total_bayar', 'Pending')");
    }
    
    // Hapus massal item yang berhasil dipesan dari database keranjang belanja
    mysqli_query($conn, "DELETE FROM keranjang WHERE id_keranjang IN ($string_id_keranjang) AND id_client = '$id_client'");
    echo "<script>alert('Pesanan massal Anda berhasil dikirim ke Admin!'); window.location='riwayat.php';</script>";
    exit;
}
?>

<div class="container py-5" style="min-height: 85vh;">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white text-dark text-start">
                <div class="p-4 text-white text-center" style="background-color: #112211; border-bottom: 3px solid #d4af37;">
                    <h4 class="serif-title mb-1 fw-bold">Konfigurasi Pengiriman Sewa</h4>
                    <p class="small text-white-50 mb-0">Lengkapi data penjemputan barang pesanan Anda</p>
                </div>
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-2 text-secondary"><i class="fa-solid fa-list-check me-1"></i> Rincian Paket Barang:</h6>
                    <ul class="list-group mb-4 small">
                        <?php 
                        $estimasi_total_1hari = 0;
                        mysqli_data_seek($query, 0);
                        while($list = mysqli_fetch_assoc($query)): 
                            $sub = $list['harga_per_hari'] * $list['jumlah'];
                            $estimasi_total_1hari += $sub;
                        ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                <span><?= $list['nama_produk']; ?> <strong>(x<?= $list['jumlah']; ?>)</strong></span>
                                <span class="text-success fw-medium">Rp <?= number_format($sub, 0, ',', '.'); ?></span>
                            </li>
                        <?php endwhile; ?>
                    </ul>

                    <form method="POST" action="">
                        <?php foreach($array_id_keranjang as $id_k): ?>
                            <input type="hidden" name="id_keranjang_pilihan[]" value="<?= $id_k; ?>">
                        <?php endforeach; ?>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nama Lengkap Penyewa</label>
                            <input type="text" class="form-control" name="nama_penyewa" placeholder="Sesuai Kartu Identitas" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nomor WhatsApp / HP Aktif</label>
                            <input type="text" class="form-control" name="no_hp" placeholder="Contoh: 0812345678" required>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Tanggal Ambil</label>
                                <input type="date" class="form-control" name="tanggal_mulai" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Durasi Sewa (Hari)</label>
                                <input type="number" class="form-control" name="durasi_hari" id="durasi_hari" min="1" placeholder="Hari" required>
                            </div>
                        </div>
                        
                        <div class="p-3 rounded-3 bg-light border mb-4">
                            <span class="text-muted small d-block mb-1">Total Biaya Akhir:</span>
                            <h3 class="text-success fw-bold mb-0" id="live_total_massal">Rp 0</h3>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="proses_checkout_massal" class="btn w-100 py-2.5 text-uppercase fw-bold text-white" style="background-color: #ee4d2d; border:none;">Kirim Formulir Pesanan</button>
                            <a href="keranjang.php" class="btn btn-outline-secondary px-4 py-2.5 text-uppercase">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('durasi_hari').addEventListener('input', function() {
    var baseHarga = <?= $estimasi_total_1hari; ?>;
    var durasi = parseInt(this.value) || 0;
    var totalAkhir = baseHarga * durasi;
    document.getElementById('live_total_massal').innerText = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(totalAkhir).replace("IDR", "Rp");
});
</script>
<?php include 'footer.php'; ?>