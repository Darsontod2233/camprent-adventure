<?php
// ==========================================
// FORMULIR TAMBAH PRODUK & STATUS STOK (tambah_produk.php)
// ==========================================
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';
include 'header.php';

$pesan_error = "";
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['tambah'])) {
    $nama_produk    = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori    = intval($_POST['id_kategori']);
    $harga_per_hari = intval($_POST['harga_per_hari']);
    $deskripsi      = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stok_status    = mysqli_real_escape_string($conn, $_POST['stok_status']); // Mengambil data stok
    
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_gambar  = $_FILES['gambar']['tmp_name'];
    
    if (!empty($nama_gambar)) {
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_file  = strtolower(pathinfo($nama_gambar, PATHINFO_EXTENSION));
        
        if (in_array($ekstensi_file, $ekstensi_valid)) {
            $gambar_baru = time() . '_' . $nama_gambar;
            $path_tujuan = 'img/' . $gambar_baru;
            
            if (move_uploaded_file($tmp_gambar, $path_tujuan)) {
                $gambar_final = $gambar_baru;
                
                // Menyimpan data beserta status stok ke database
                $insert_sql = "INSERT INTO produk (nama_produk, id_kategori, harga_per_hari, deskripsi, gambar, stok_status) 
                               VALUES ('$nama_produk', '$id_kategori', '$harga_per_hari', '$deskripsi', '$gambar_final', '$stok_status')";
                
                if (mysqli_query($conn, $insert_sql)) {
                    echo "<script>alert('Alat baru dengan deskripsi stok berhasil ditambahkan!'); window.location='manajemen_alat.php';</script>";
                    exit;
                } else {
                    $pesan_error = "Gagal menyimpan ke database: " . mysqli_error($conn);
                }
            } else {
                $pesan_error = "Gagal mengupload file foto.";
            }
        } else {
            $pesan_error = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
        }
    } else {
        $pesan_error = "Anda wajib memilih foto alat camping!";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 bg-white rounded-3">
                <div class="card-body p-5">
                    <h3 class="serif-title mb-4 text-dark"><i class="fa-solid fa-folder-plus text-warning me-2"></i> Tambah Koleksi Alat Premium</h3>
                    
                    <?php if(!empty($pesan_error)): ?>
                        <div class="alert alert-danger"><?= $pesan_error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Alat Camping</label>
                            <input type="text" class="form-control" name="nama_produk" placeholder="Contoh: Tenda Eiger Luxury 4P" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Kategori</label>
                                <select class="form-select" name="id_kategori" required>
                                    <option value="">-- Pilih --</option>
                                    <?php while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?= $kat['id_kategori']; ?>"><?= $kat['nama_kategori']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Harga Sewa / Hari (Rp)</label>
                                <input type="number" class="form-control" name="harga_per_hari" placeholder="Contoh: 150000" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold text-primary">Status Stok Awal</label>
                                <select class="form-select border-primary" name="stok_status" required>
                                    <option value="Ready" selected>Ready (Tersedia)</option>
                                    <option value="On Rent">On Rent (Sedang Disewa)</option>
                                    <option value="Maintenance">Maintenance (Perawatan)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi Produk</label>
                            <textarea class="form-control" name="deskripsi" rows="4" placeholder="Tuliskan spesifikasi mewah alat di sini..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-success">Upload Foto Alat Camping</label>
                            <input type="file" class="form-control" name="gambar" accept="image/*" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="tambah" class="btn btn-gold px-4 py-2 text-uppercase">Simpan Alat</button>
                            <a href="manajemen_alat.php" class="btn btn-outline-secondary px-4 py-2 text-uppercase">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>