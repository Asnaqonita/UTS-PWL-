<?php
// ==========================================
// 1. INISIASI SESI & KONEKSI DATABASE
// ==========================================
session_start();
require_once 'koneksi.php';

$error = '';

// ==========================================
// 2. PROSES PENANGANAN FORM LOGIN (POST)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil dan membersihkan input email dan password dari form
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Memeriksa apakah input email dan password tidak kosong
    if (!empty($email) && !empty($password)) {
        // Menyiapkan kueri untuk mencari akun berdasarkan email dan memastikan akun aktif (belum di-soft delete)
        $stmt = $conn->prepare("SELECT * FROM accounts WHERE email = ? AND deleted_at IS NULL");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // ==========================================
        // 3. PENGECEKAN & VERIFIKASI PASSWORD HASH
        // ==========================================
        // Memeriksa apakah user ditemukan dan mencocokkan password mentah dengan password terenkripsi (hash) di database
        if ($user && password_verify($password, $user['password'])) {
            // Jika valid, simpan data penting ke dalam variabel sesi ($_SESSION)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            // Alihkan (redirect) pengguna ke halaman utama manajemen akun
            header('Location: accounts.php');
            exit;
        } else {
            // Pesan error jika email atau password salah
            $error = "Email atau password salah!";
        }
    } else {
        // Pesan error jika ada kolom yang kosong
        $error = "Semua kolom wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Akun</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/style.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

    <!-- Kotak Kartu Login (Login Card Container) -->
    <div class="card login-card p-4 p-md-5 bg-white">
        <div class="card-body p-0">
            
            <!-- Ikon Header / Brand Logo dengan Bootstrap Icons -->
            <div class="brand-icon-box">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <!-- Judul & Deskripsi Halaman Login -->
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">Manajemen Akun</h4>
                <p class="text-muted small">Masuk pakai email dan password kamu.</p>
            </div>

            <!-- Menampilkan Pesan Error jika Login Gagal -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small text-center mb-3">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Form Autentikasi Pengguna -->
            <form action="" method="POST">
                <!-- Input Email -->
                <div class="mb-3">
                    <label class="form-label fw-medium text-secondary small">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="" required autofocus>
                </div>

                <!-- Input Password -->
                <div class="mb-4">
                    <label class="form-label fw-medium text-secondary small">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="" required>
                </div>

                <!-- Tombol Submit / Tombol Masuk -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>