<?php
// ==========================================
// 1. INISIASI SESI, KONEKSI & VALIDASI ID
// ==========================================
session_start();
// Memeriksa apakah pengguna sudah login. Jika belum, arahkan kembali ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once '../koneksi.php';

// Mengambil parameter ID dari URL. Jika tidak ada, kembalikan ke halaman manajemen jenis aksi.
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../actions.php');
    exit;
}

// ==========================================
// 2. MENGAMBIL DATA LAMA YANG AKAN DIEDIT
// ==========================================
$stmt = $conn->prepare("SELECT * FROM actions WHERE id = ? AND deleted_at IS NULL");
$stmt->execute([$id]);
$data = $stmt->fetch();

// Jika data tidak ditemukan atau sudah dihapus (soft delete), alihkan kembali ke halaman utama
if (!$data) {
    header('Location: ../actions.php');
    exit;
}

$error = '';

// ==========================================
// 3. PROSES PENANGANAN FORM SUBMIT (UPDATE)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validasi input: memastikan nama aksi tidak kosong
    if (!empty($name)) {
        // Menyiapkan kueri SQL untuk memperbarui data berdasarkan ID menggunakan Prepared Statements
        $stmt = $conn->prepare("UPDATE actions SET name = ?, description = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $id])) {
            // Jika berhasil, arahkan kembali ke halaman manajemen jenis aksi
            header('Location: ../actions.php');
            exit;
        } else {
            $error = "Gagal memperbarui data.";
        }
    } else {
        $error = "Nama aksi tidak boleh kosong!";
    }
}

// Memuat komponen tata letak (header dan sidebar dengan penyesuaian direktori folder)
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
?>

<!-- ========================================== -->
<!-- 4. ANTARMUKA / FORM EDIT JENIS AKSI         -->
<!-- ========================================== -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold m-0" style="color: #2b2d42;">Edit Jenis Aksi</h5>
            </div>
            <div class="card-body p-4">
                <!-- Menampilkan Pesan Error Jika Ada Kesalahan Validasi -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <!-- Form Edit Data -->
                <form action="" method="POST">
                    <!-- Input Nama Aksi -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Aksi</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']); ?>" required>
                    </div>

                    <!-- Input Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($data['description']); ?></textarea>
                    </div>

                    <!-- Tombol Aksi Form -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4" style="background-color: #3b82f6; border: none;">Update</button>
                        <a href="../actions.php" class="btn btn-secondary px-4" style="background-color: #6b7280; border: none;">Batal</a>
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