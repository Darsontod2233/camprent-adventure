<?php
// ==========================================
// HALAMAN LOGIN UTUH (login.php)
// ==========================================
session_start();
include 'config.php';
include 'header.php';

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Menggunakan plain text 'admin123' sesuai setup awal Anda

    // Query memeriksa ke tabel admin
    $query  = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        echo "<script>alert('Selamat Datang VIP Admin!'); window.location='admin.php';</script>";
        exit;
    } else {
        $error = "Username atau Password Admin salah!";
    }
}
?>

<div class="container py-5" style="min-height: 75vh;">
    <div class="row justify-content-center my-5">
        <div class="col-md-5">
            <div class="card shadow border-0 rounded-3 bg-white">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-lock text-warning fa-3x mb-2"></i>
                        <h3 class="serif-title fw-bold text-dark mb-0">VIP Access</h3>
                        <p class="text-muted small">Silakan masuk ke Control Room CampRent</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger small py-2"><?= $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted small"></i></span>
                                <input type="text" class="form-control border-start-0" name="username" placeholder="Masukkan username" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-key text-muted small"></i></span>
                                <input type="password" class="form-control border-start-0" name="password" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-gold w-100 py-2.5 rounded text-uppercase fw-bold shadow-sm">Masuk Sistem</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>