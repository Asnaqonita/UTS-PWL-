<?php
// ==========================================
// 1. INISIASI SESI & KONEKSI DATABASE
// ==========================================
session_start();
// Memeriksa apakah pengguna sudah login. Jika belum, dialihkan ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once '../koneksi.php';

$error = '';

// ==========================================
// 2. PROSES PENANGANAN FORM SUBMIT (INSERT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validasi input: memastikan nama tipe akun tidak kosong
    if (!empty($name)) {
        // Menghasilkan ID unik menggunakan fungsi uniqid() untuk kolom bertipe VARCHAR(36)
        $id = uniqid();

        // Menyiapkan kueri SQL untuk memasukkan data baru menggunakan Prepared Statements
        $stmt = $conn->prepare("INSERT INTO account_type (id, code, name, description) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$id, $code, $name, $description])) {
            // Jika berhasil disimpan, arahkan kembali ke halaman manajemen tipe akun
            header('Location: ../account_type.php');
            exit;
        } else {
            $error = "Gagal menyimpan data.";
        }
    } else {
        $error = "Nama tipe akun tidak boleh kosong!";
    }
}

// Memuat komponen tata letak (header dan sidebar dengan penyesuaian direktori folder)
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
?>

<!-- ========================================== -->
<!-- 3. ANTARMUKA / FORM TAMBAH TIPE AKUN       -->
<!-- ========================================== -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold m-0" style="color: #2b2d42;">Tambah Tipe Akun</h5>
            </div>
            <div class="card-body p-4">
                <!-- Menampilkan Pesan Error Jika Validasi Gagal -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <!-- Form Tambah Data -->
                <form action="" method="POST">
                    <!-- Input Nama Tipe Akun -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Tipe Akun</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Admin, Dosen, Mahasiswa" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Code</label>
                        <input type="text" name="code" class="form-control" placeholder="Masukkan Kode" required>
                </div>

                    <!-- Input Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Tuliskan deskripsi atau hak akses."></textarea>
                    </div>

                    <!-- Tombol Aksi Form -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Simpan</button>
                        <a href="../account_type.php" class="btn btn-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
// Memuat komponen footer
require_once '../layouts/footer.php'; 
?>