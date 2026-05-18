<?php
// ==========================================
// JUDUL: KATALOG PRODUK ADVANCED INTERACTIVE (produk.php)
// ==========================================
include 'config.php';
include 'header.php';

$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");
$id_kategori_pilihan = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

if ($id_kategori_pilihan > 0) {
    $query = "SELECT produk.*, kategori.nama_kategori FROM produk 
              JOIN kategori ON produk.id_kategori = kategori.id_kategori 
              WHERE produk.id_kategori = '$id_kategori_pilihan' ORDER BY produk.id_produk DESC";
} else {
    $query = "SELECT produk.*, kategori.nama_kategori FROM produk 
              JOIN kategori ON produk.id_kategori = kategori.id_kategori ORDER BY produk.id_produk DESC";
}
$result = mysqli_query($conn, $query);
?>

<div style="background-color: #f0f3f0; min-height: 90vh; padding: 40px 0;">
    <div class="container">
        
        <div class="p-4 mb-5 rounded-4 bg-white shadow-sm" style="border: 1px solid #e2eae2;">
            <div class="row align-items-center g-3">
                
                <div class="col-lg-4 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 20px 0 0 20px;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" id="inputCariAlat" class="form-control bg-light border-start-0 ps-1" placeholder="Cari alat camping Anda..." style="border-radius: 0 20px 20px 0; font-size: 0.9rem;">
                    </div>
                </div>

                <div class="col-lg-8 col-md-7 text-md-end text-center">
                    <div class="d-flex flex-wrap justify-content-md-end justify-content-center gap-2">
                        <a href="produk.php" class="btn <?= ($id_kategori_pilihan == 0) ? 'btn-gold' : 'btn-outline-secondary'; ?> btn-sm px-3 rounded-pill fw-medium">
                            <i class="fa-solid fa-border-all me-1"></i> Semua Alat
                        </a>
                        
                        <?php while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                            <a href="produk.php?kategori=<?= $kat['id_kategori']; ?>" class="btn <?= ($id_kategori_pilihan == $kat['id_kategori']) ? 'btn-gold' : 'btn-outline-secondary'; ?> btn-sm px-3 rounded-pill fw-medium">
                                <?= $kat['nama_kategori']; ?>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </div>

            </div>
        </div>

        <div class="row g-4" id="kontainerKatalog">
            <?php if (mysqli_num_rows($result) == 0) : ?>
                <div class="col-12 text-center py-5" id="notifKosong">
                    <i class="fa-solid fa-boxes-packing fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada alat camping di kategori ini.</h5>
                </div>
            <?php else : while ($row = mysqli_fetch_assoc($result)) : 
                $src_gambar = (strpos($row['gambar'], 'http') !== false) ? $row['gambar'] : 'img/' . $row['gambar'];
                $status_stok = isset($row['stok_status']) ? $row['stok_status'] : 'Ready';
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 item-produk" data-nama="<?= strtolower($row['nama_produk']); ?>">
                    <div class="card card-luxury h-100 shadow-sm border-0 rounded-3 overflow-hidden bg-white file-card-style">
                        
                        <div class="text-center bg-light p-3 wadah-foto-produk" style="height: 190px; display: flex; align-items: center; justify-content: center; position: relative;">
                            <img src="<?= $src_gambar; ?>" class="img-fluid foto-produk-efek" alt="<?= $row['nama_produk']; ?>" style="max-height: 100%; object-fit: contain; transition: transform 0.3s ease;">
                        </div>
                        
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-uppercase px-2 py-1" style="font-size: 0.6rem; background-color: #112211 !important; color: #fff; letter-spacing: 0.5px;">
                                    <?= $row['nama_kategori']; ?>
                                </span>
                                
                                <?php if($status_stok == 'Ready'): ?>
                                    <span class="text-success small fw-bold d-flex align-items-center" style="font-size: 0.75rem;"><i class="fa-solid fa-circle text-success me-1.5" style="font-size:0.45rem;"></i> Ready</span>
                                <?php elseif($status_stok == 'On Rent'): ?>
                                    <span class="text-warning small fw-bold d-flex align-items-center" style="font-size: 0.75rem;"><i class="fa-solid fa-circle text-warning me-1.5" style="font-size:0.45rem;"></i> Booked</span>
                                <?php else: ?>
                                    <span class="text-danger small fw-bold d-flex align-items-center" style="font-size: 0.75rem;"><i class="fa-solid fa-circle text-danger me-1.5" style="font-size:0.45rem;"></i> Perawatan</span>
                                <?php endif; ?>
                            </div>

                            <h6 class="fw-bold card-title mb-1 text-dark text-truncate-2" style="font-size: 0.95rem; height: 2.4rem; line-height: 1.2; overflow: hidden;"><?= $row['nama_produk']; ?></h6>
                            <p class="text-muted small flex-grow-1 mb-3 text-truncate-3" style="line-height: 1.4; font-size: 0.8rem; height: 3.3rem; overflow: hidden;"><?= $row['deskripsi']; ?></p>
                            
                            <div class="pt-2.5 border-top border-light-subtle">
                                <span class="text-muted d-block mb-0.5" style="font-size: 0.7rem;">Tarif Sewa:</span>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="text-success fw-bold mb-0" style="font-size: 0.95rem; letter-spacing: -0.2px;">
                                        Rp <?= number_format($row['harga_per_hari'], 0, ',', '.'); ?><span class="text-muted fw-normal" style="font-size: 0.7rem;">/hari</span>
                                    </h6>
                                </div>

                                <?php if (!isset($_SESSION['admin_logged_in'])): ?>
                                    <form action="keranjang_proses.php" method="POST" class="mt-2">
                                        <input type="hidden" name="id_produk" value="<?= $row['id_produk']; ?>">
                                        
                                        <?php if($status_stok == 'Ready'): ?>
                                            <div class="row g-2 align-items-center">
                                                <div class="col-4">
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" name="jumlah" class="form-control text-center border-secondary fw-bold" value="1" min="1" style="font-size: 0.8rem; height: 31px; border-radius: 4px;">
                                                    </div>
                                                </div>
                                                <div class="col-8">
                                                    <button type="submit" name="add_to_cart" class="btn btn-gold btn-sm w-100 fw-bold text-uppercase tracking-wider" style="font-size: 0.6rem; height: 31px;">
                                                        <i class="fa-solid fa-cart-plus me-1"></i> + Keranjang
                                                    </button>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary btn-sm w-100 fw-bold text-uppercase tracking-wider" style="font-size: 0.6rem; height: 31px;" disabled>Full</button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <div class="text-center bg-light text-secondary rounded py-1.5 border" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-eye me-1"></i> Mode Pratinjau Admin
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; endif; ?>
            
            <div class="col-12 text-center py-5 d-none" id="notifPencarianKosong">
                <i class="fa-solid fa-magnifying-glass-blur fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Alat camping yang Anda cari tidak ditemukan.</h5>
            </div>
        </div>

    </div>
</div>

<style>
    /* Menjaga tinggi deskripsi tetap seragam agar layout tidak naik turun */
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .text-truncate-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; }
    .pt-2.5 { padding-top: 0.65rem !important; }
    .me-1.5 { margin-right: 0.35rem !important; }
    
    /* Efek Interaksi Gambar Saat Kartu Disorot */
    .file-card-style:hover .foto-produk-efek {
        transform: translateY(-5px) scale(1.03);
    }
</style>

<script>
document.getElementById('inputCariAlat').addEventListener('input', function() {
    let kataKunci = this.value.toLowerCase().trim();
    let items = document.querySelectorAll('.item-produk');
    let adaYangCocok = false;

    items.forEach(function(item) {
        let namaProduk = item.getAttribute('data-nama');
        if (namaProduk.includes(kataKunci)) {
            item.classList.remove('d-none');
            adaYangCocok = true;
        } else {
            item.classList.add('d-none');
        }
    });

    let notifKosong = document.getElementById('notifPencarianKosong');
    if (!adaYangCocok && kataKunci !== '') {
        notifKosong.classList.remove('d-none');
    } else {
        notifKosong.classList.add('d-none');
    }
});
</script> 

<?php include 'footer.php'; ?>