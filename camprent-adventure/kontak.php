<?php
// ==========================================
// HALAMAN HUBUNGI KAMI (kontak.php)
// ==========================================
include 'config.php';
include 'header.php';

// --- SILAKAN GANTI DATA KONTAK ANDA DI BAWAH INI ---
$alamat_baru = "Jl. Raya Manukan, RW.RT.4,Manukan,Condongcatur,Kec.Depok,Kabupaten Sleman,Daerah Istimewa Yogyakarta";
$telp_baru   = "+62 896-1850-1448"; // Ganti dengan nomor telepon/WhatsApp Anda
$email_baru  = "camprentboys@camprentadventure.com";
// ---------------------------------------------------
?>

<div class="bg-dark text-white text-center py-5" style="background: linear-gradient(rgba(17, 34, 17, 0.7), rgba(17, 34, 17, 0.85)), url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&q=80&w=1200') no-repeat center center/cover;">
    <div class="container py-3">
        <h1 class="display-4 serif-title mb-2 fw-bold">Hubungi VIP Lounge Kami</h1>
        <p class="lead text-light-50 mb-0">Butuh konsultasi alat? Tim ahli kami siap membantu Anda 24/7.</p>
    </div>
</div>

<div class="container py-5" style="min-height: 70vh;">
    <div class="row g-5 align-items-center">
        
        <div class="col-lg-5">
            <div class="card card-luxury bg-dark text-white p-4 p-md-5 rounded-3 border-0" style="background-color: #112211 !important; border-left: 5px solid #d4af37 !important;">
                <h3 class="serif-title text-warning mb-4 fw-bold">CampRent HQ</h3>
                
                <div class="d-flex mb-4 gap-3 align-items-start">
                    <div class="bg-warning text-dark rounded p-2.5 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-location-dot fs-5"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary fw-bold mb-1 small text-uppercase">Alamat Kantor</h6>
                        <p class="mb-0 text-light small" style="line-height: 1.6;"><?= $alamat_baru; ?></p>
                    </div>
                </div>

                <div class="d-flex mb-4 gap-3 align-items-start">
                    <div class="bg-warning text-dark rounded p-2.5 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-phone fs-5"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary fw-bold mb-1 small text-uppercase">Nomor Telepon</h6>
                        <p class="mb-0 text-light fw-medium"><?= $telp_baru; ?></p>
                    </div>
                </div>

                <div class="d-flex gap-3 align-items-start">
                    <div class="bg-warning text-dark rounded p-2.5 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-envelope fs-5"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary fw-bold mb-1 small text-uppercase">Email Resmi</h6>
                        <p class="mb-0 text-light small"><?= $email_baru; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0 bg-white p-4 p-md-5 rounded-3">
                <h3 class="serif-title text-dark mb-4 fw-bold">Kirim Pesan Instan</h3>
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Nama Anda</label>
                            <input type="text" class="form-control py-2.5" placeholder="Nama lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Alamat Email</label>
                            <input type="email" class="form-control py-2.5" placeholder="Email aktif" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Subjek Perihal</label>
                        <input type="text" class="form-control py-2.5" placeholder="Contoh: Kerja sama / Sewa korporat" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Tuliskan pesan Anda...</label>
                        <textarea class="form-control" rows="5" placeholder="Ketik detail pertanyaan Anda di sini..." required></textarea>
                    </div>
                    <button type="button" onclick="alert('Terima kasih, pesan Anda berhasil terkirim ke sistem Concierge kami!');" class="btn btn-gold px-4 py-2.5 text-uppercase fw-bold shadow-sm">Kirim Pesan</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>