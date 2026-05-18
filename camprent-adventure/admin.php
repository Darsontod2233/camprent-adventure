<?php
// ==========================================
// JUDUL: MONITORING TRANSAKSI SEWA (admin.php)
// ==========================================
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';
include 'header.php';

// PROSES STATUS TRANSAKSI SEWA
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $aksi = $_GET['aksi'];
    if ($aksi == 'konfirmasi') {
        mysqli_query($conn, "UPDATE sewa SET status_sewa = 'Dikonfirmasi' WHERE id_sewa = '$id'");
        echo "<script>window.location='admin.php';</script>";
    } elseif ($aksi == 'selesai') {
        mysqli_query($conn, "UPDATE sewa SET status_sewa = 'Selesai' WHERE id_sewa = '$id'");
        echo "<script>window.location='admin.php';</script>";
    }
}

// Ambil Data Transaksi
$transaksi_res = mysqli_query($conn, "SELECT sewa.*, produk.nama_produk FROM sewa JOIN produk ON sewa.id_produk = produk.id_produk ORDER BY sewa.id_sewa DESC");
?>

<div class="container py-5" style="min-height: 80vh;">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 border-bottom pb-4 gap-3">
        <div>
            <h2 class="serif-title text-dark mb-1"><i class="fa-solid fa-receipt text-warning me-2"></i> VIP Order Station</h2>
            <p class="text-muted small mb-0">Manajemen verifikasi pemesanan sewa alat dari pelanggan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="admin.php" class="btn btn-dark px-4 py-2.5 rounded-3 fw-bold small text-uppercase"><i class="fa-solid fa-receipt me-2"></i> Pesanan Masuk</a>
            <a href="manajemen_alat.php" class="btn btn-outline-dark px-4 py-2.5 rounded-3 fw-bold small text-uppercase"><i class="fa-solid fa-boxes-stacked me-2"></i> Kelola Koleksi Alat</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 bg-white rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="p-3">ID Order</th>
                        <th>Nama Pelanggan</th>
                        <th>Alat Premium</th>
                        <th>Tanggal Sewa</th>
                        <th>Durasi</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($transaksi_res) == 0): ?>
                        <tr><td colspan="8" class="text-center p-5 text-muted"><i class="fa-solid fa-inbox fa-2x mb-3 d-block text-secondary"></i>Belum ada transaksi sewa yang masuk.</td></tr>
                    <?php else: while($row = mysqli_fetch_assoc($transaksi_res)): ?>
                    <tr>
                        <td class="p-3 fw-bold">CR-00<?= $row['id_sewa']; ?></td>
                        <td><strong><?= $row['nama_penyewa']; ?></strong><br><span class="text-muted small"><i class="fa-solid fa-phone fa-xs"></i> <?= $row['no_hp']; ?></span></td>
                        <td><span class="fw-medium text-dark"><?= $row['nama_produk']; ?></span></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_mulai'])); ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row['durasi_hari']; ?> Hari</span></td>
                        <td class="text-success fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                            if($row['status_sewa'] == 'Pending') echo '<span class="badge bg-warning text-dark py-2 px-3 rounded-pill">Pending</span>';
                            elseif($row['status_sewa'] == 'Dikonfirmasi') echo '<span class="badge bg-info text-white py-2 px-3 rounded-pill">Dikonfirmasi</span>';
                            else echo '<span class="badge bg-success py-2 px-3 rounded-pill">Selesai</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['status_sewa'] == 'Pending'): ?>
                                <a href="admin.php?aksi=konfirmasi&id=<?= $row['id_sewa']; ?>" class="btn btn-sm btn-outline-info px-3 rounded-pill"><i class="fa-solid fa-check"></i> Setujui</a>
                            <?php elseif($row['status_sewa'] == 'Dikonfirmasi'): ?>
                                <a href="admin.php?aksi=selesai&id=<?= $row['id_sewa']; ?>" class="btn btn-sm btn-success text-white px-3 rounded-pill"><i class="fa-solid fa-box-open"></i> Selesai</a>
                            <?php else: ?>
                                <span class="text-muted small fw-medium"><i class="fa-solid fa-circle-check text-success"></i> Selesai</span>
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