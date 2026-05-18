<?php
// ==========================================
// MANAJEMEN INVENTARIS + BADGE STOK (manajemen_alat.php)
// ==========================================
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';
include 'header.php';

if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus_produk' && isset($_GET['id'])) {
    $id_hapus = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk = '$id_hapus'");
    echo "<script>alert('Alat berhasil dihapus dari beranda!'); window.location='manajemen_alat.php';</script>";
}

$produk_res = mysqli_query($conn, "SELECT produk.*, kategori.nama_kategori FROM produk JOIN kategori ON produk.id_kategori = kategori.id_kategori ORDER BY produk.id_produk DESC");
?>

<div class="container py-5" style="min-height: 80vh;">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 border-bottom pb-4 gap-3">
        <div>
            <h2 class="serif-title text-dark mb-1"><i class="fa-solid fa-boxes-stacked text-warning me-2"></i> VIP Stockroom</h2>
            <p class="text-muted small mb-0">Manajemen penambahan, pengeditan, dan pemantauan status operasional alat.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="admin.php" class="btn btn-outline-dark px-4 py-2.5 rounded-3 fw-bold small text-uppercase"><i class="fa-solid fa-receipt me-2"></i> Pesanan Masuk</a>
            <a href="manajemen_alat.php" class="btn btn-dark px-4 py-2.5 rounded-3 fw-bold small text-uppercase"><i class="fa-solid fa-boxes-stacked me-2"></i> Kelola Koleksi Alat</a>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="serif-title mb-0 text-secondary"><i class="fa-solid fa-layer-group text-warning me-2"></i> Koleksi Alat Aktif</h4>
        <a href="tambah_produk.php" class="btn btn-gold px-4 py-2 rounded-3 fw-bold small text-uppercase shadow-sm"><i class="fa-solid fa-plus me-2"></i> Tambah Alat Baru</a>
    </div>

    <div class="card shadow-sm border-0 bg-white rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="p-3">Foto</th>
                        <th>Nama Alat Premium</th>
                        <th>Kategori</th>
                        <th>Harga / Hari</th>
                        <th>Status Stok</th> <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($produk_res) == 0): ?>
                        <tr><td colspan="6" class="text-center p-5 text-muted">Belum ada koleksi alat di database.</td></tr>
                    <?php else: while($prod = mysqli_fetch_assoc($produk_res)): 
                        $src_gambar = (strpos($prod['gambar'], 'http') !== false) ? $prod['gambar'] : 'img/' . $prod['gambar'];
                    ?>
                    <tr>
                        <td class="p-3">
                            <img src="<?= $src_gambar; ?>" class="rounded shadow-sm border" style="width: 70px; height: 50px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-dark"><?= $prod['nama_produk']; ?></td>
                        <td><span class="badge bg-secondary px-3 py-2 rounded-pill" style="background-color: #112211 !important;"><?= $prod['nama_kategori']; ?></span></td>
                        <td class="text-success fw-bold">Rp <?= number_format($prod['harga_per_hari'], 0, ',', '.'); ?></td>
                        
                        <td>
                            <?php 
                            $status = isset($prod['stok_status']) ? $prod['stok_status'] : 'Ready';
                            if($status == 'Ready') echo '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i> Ready</span>';
                            elseif($status == 'On Rent') echo '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fa-solid fa-truck-fast me-1"></i> On Rent</span>';
                            else echo '<span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fa-solid fa-screwdriver-wrench me-1"></i> Maintenance</span>';
                            ?>
                        </td>
                        
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="edit_produk.php?id=<?= $prod['id_produk']; ?>" class="btn btn-sm btn-outline-warning px-3 rounded-pill"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a href="manajemen_alat.php?aksi=hapus_produk&id=<?= $prod['id_produk']; ?>" class="btn btn-sm btn-outline-danger px-3 rounded-pill" onclick="return confirm('Apakah Anda yakin?');"><i class="fa-solid fa-trash-can"></i> Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>