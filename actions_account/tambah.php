<?php
// ==========================================
// 1. KONEKSI & PENGAMBILAN DATA TIPE AKUN
// ==========================================

session_start();
// Memeriksa apakah pengguna sudah login. Jika belum, arahkan kembali ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once '../koneksi.php';

// Mengambil seluruh data tipe akun untuk ditampilkan pada elemen dropdown pilihan di form
$stmtTypes = $conn->query("SELECT * FROM account_type");
$accountTypes = $stmtTypes->fetchAll();

$error = '';

// ==========================================
// 2. PROSES PENANGANAN FORM SUBMIT (INSERT AKUN BARU)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    // Mengamankan password menggunakan fungsi bawaan password_hash() dengan algoritma default (Bcrypt)
    $pass    = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $type_id = $_POST['account_type_id'];
    $status  = $_POST['status'];
    $id_type = $_POST['identification_type'];
    $id_num  = $_POST['identification_number'];

    // Validasi sederhana: memastikan kolom wajib tidak kosong
    if (empty($name) || empty($email) || empty($_POST['password'])) {
        $error = 'Nama, email, dan password wajib diisi!';
    } else {
        // ==========================================
        // 3. PEMBUATAN UUID V4 (VARCHAR 36)
        // ==========================================
        // Menghasilkan string UUID v4 secara acak yang unik untuk kolom ID bertipe string (VARCHAR(36))
        $id = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        // Menyiapkan kueri SQL untuk memasukkan data baru ke tabel accounts menggunakan Prepared Statements
        $stmt = $conn->prepare("INSERT INTO accounts (id, name, email, password, account_type_id, status, identification_number, identification_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $name, $email, $pass, $type_id, $status, $id_num, $id_type]);

        // Setelah berhasil, arahkan kembali ke halaman manajemen akun utama
        header('Location: ../accounts.php');
        exit;
    }
}

// Memuat komponen tata letak (header dan sidebar dengan penyesuaian direktori folder)
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
?>

<!-- ========================================== -->
<!-- 4. ANTARMUKA / FORM TAMBAH AKUN BARU       -->
<!-- ========================================== -->
<div class="container-fluid" style="max-width: 700px;">
    <h3 class="fw-bold mb-4">Tambah Akun Baru</h3>
    
    <!-- Menampilkan pesan error jika validasi gagal -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm p-4">
        <form action="" method="POST">
            <!-- Input Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <!-- Input Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <!-- Input Password -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <!-- Dropdown Pilihan Tipe Akun (Berelasi dengan tabel account_type) -->
            <div class="mb-3">
                <label class="form-label">Tipe Akun</label>
                <select name="account_type_id" class="form-select" required>
                    <option value="">-- Pilih Tipe Akun --</option>
                    <?php foreach ($accountTypes as $t): ?>
                        <option value="<?= $t['id']; ?>"><?= htmlspecialchars($t['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Kolom Gabungan Jenis ID (NIM/NIP) dan Nomor ID -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Jenis ID</label>
                    <select name="identification_type" class="form-select">
                        <option value="NIM">NIM</option>
                        <option value="NIP">NIP</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nomor ID</label>
                    <input type="text" name="identification_number" class="form-control">
                </div>
            </div>
            
            <!-- Dropdown Status Akun (Aktif / Nonaktif) -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
            </div>
            
            <!-- Tombol Aksi Form -->
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="../accounts.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php 
// Memuat komponen footer
require_once '../layouts/footer.php'; 
?>