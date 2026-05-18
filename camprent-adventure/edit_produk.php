<?php
// ==========================================
// JUDUL: EDIT PRODUK UTUH + STOK (edit_produk.php)
// ==========================================
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';
include 'header.php';

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='manajemen_alat.php';</script>";
    exit;
}

$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['update'])) {
    $nama_produk    = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori    = intval($_POST['id_kategori']);
    $harga_per_hari = intval($_POST['harga_per_hari']);
    $deskripsi      = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stok_status    = mysqli_real_escape_string($conn, $_POST['stok_status']);
    
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_gambar  = $_FILES['gambar']['tmp_name'];
    
    if (!empty($nama_gambar)) {
        $gambar_baru = time() . '_' . $nama_gambar;
        move_uploaded_file($tmp_gambar, 'img/' . $gambar_baru);
        $update_sql = "UPDATE produk SET nama_produk='$nama_produk', id_kategori='$id_kategori', harga_per_hari='$harga_per_hari', deskripsi='$deskripsi', gambar='$gambar_baru', stok_status='$stok_status' WHERE id_produk='$id'";
    } else {
        $update_sql = "UPDATE produk SET nama_produk='$nama_produk', id_kategori='$id_kategori', harga_per_hari='$harga_per_hari', deskripsi='$deskripsi', stok_status='$stok_status' WHERE id_produk='$id'";
    }
    
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Data alat berhasil diperbarui!'); window.location='manajemen_alat.php';</script>";
        exit;
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 bg-white rounded-3">
                <div class="card-body p-5">
                    <h3 class="serif-title mb-4 text-dark"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Alat Premium</h3>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Alat Camping</label>
                            <input type="text" class="form-control" name="nama_produk" value="<?= $data['nama_produk']; ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Kategori</label>
                                <select class="form-select" name="id_kategori" required>
                                    <?php while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>><?= $kat['nama_kategori']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Harga / Hari (Rp)</label>
                                <input type="number" class="form-control" name="harga_per_hari" value="<?= $data['harga_per_hari']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold text-primary">Status Stok</label>
                                <select class="form-select border-primary" name="stok_status" required>
                                    <option value="Ready" <?= ($data['stok_status'] == 'Ready') ? 'selected' : ''; ?>>Ready</option>
                                    <option value="On Rent" <?= ($data['stok_status'] == 'On Rent') ? 'selected' : ''; ?>>On Rent</option>
                                    <option value="Maintenance" <?= ($data['stok_status'] == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="4" required><?= $data['deskripsi']; ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-success">Ganti Foto (Biarkan kosong jika tidak ingin diubah)</label>
                            <input type="file" class="form-control" name="gambar" accept="image/*">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="update" class="btn btn-gold px-4 py-2 text-uppercase">Simpan Perubahan</button>
                            <a href="manajemen_alat.php" class="btn btn-outline-secondary px-4 py-2 text-uppercase">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>