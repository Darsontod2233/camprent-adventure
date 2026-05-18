<?php
// ==========================================
// JUDUL: TRACKING HISTORY PEMESANAN CLIENT (riwayat.php)
// ==========================================
include 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_client = $_SESSION['user_id'];

// Menampilkan data sewa khusus client yang sedang login
$query = mysqli_query($conn, "SELECT sewa.*, produk.nama_produk FROM sewa 
                              JOIN produk ON sewa.id_produk = produk.id_produk 
                              WHERE sewa.id_client = '$id_client'
                              ORDER BY sewa.id_sewa DESC");
?>

<div class="container py-5" style="min-height: 80vh;">
    <div class="d-flex align-items-center gap-2 mb-4 bg-white p-3 rounded shadow-sm border-start border-3 border-warning">
        <i class="fa-solid fa-clock-rotate-left text-warning fs-4"></i>
        <h4 class="serif-title fw-bold text-dark m-0">Riwayat & Status Penyewaan</h4>
    </div>
    
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0 text-start">
                <thead class="table-light">
                    <tr class="small text-secondary">
                        <th>Kode Invoice</th>
                        <th>Nama Alat Outdoor</th>
                        <th>Nama Penyewa</th>
                        <th>Tanggal Ambil</th>
                        <th class="text-center">Durasi</th>
                        <th>Total Bayar</th>
                        <th class="text-center">Status Validasi Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Anda belum memiliki riwayat konfigurasi sewa alat outdoor.</td>
                        </tr>
                    <?php else: while($row = mysqli_fetch_assoc($query)): 
                        $status = isset($row['status_sewa']) ? $row['status_sewa'] : 'Pending';
                    ?>
                        <tr class="text-dark small">
                            <td class="fw-bold text-secondary">#TRX-<?= $row['id_sewa']; ?></td>
                            <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                            <td class="text-muted"><?= $row['nama_penyewa']; ?></td>
                            <td><?= date('d M Y', strtotime($row['tanggal_mulai'])); ?></td>
                            <td class="text-center fw-medium"><?= $row['durasi_hari']; ?> Hari</td>
                            <td class="text-success fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <?php if($status == 'Pending'): ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-spinner fa-spin me-1"></i> Menunggu Konfirmasi
                                    </span>
                                <?php elseif($status == 'Dikonfirmasi'): ?>
                                    <span class="badge bg-info text-white px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-circle-check me-1"></i> Disetujui Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-box-open me-1"></i> Transaksi Selesai
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>