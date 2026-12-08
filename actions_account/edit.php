<?php
// ==========================================
// 1. KONEKSI & PENGAMBILAN DATA AKUN BERDASARKAN ID
// ==========================================
session_start();
// Memeriksa apakah pengguna sudah login. Jika belum, arahkan kembali ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../koneksi.php';

// Mengambil parameter ID dari URL, jika kosong berikan nilai string kosong
$id = $_GET['id'] ?? '';

// Menyiapkan dan mengeksekusi kueri untuk mengambil data akun yang akan diedit
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->execute([$id]);
$account = $stmt->fetch();

// Jika data akun tidak ditemukan di database, hentikan program dan tampilkan pesan error
if (!$account) {
    die("Data akun tidak ditemukan!");
}

// Mengambil seluruh data pilihan tipe akun untuk elemen dropdown (select)
$stmtTypes = $conn->query("SELECT * FROM account_type");
$accountTypes = $stmtTypes->fetchAll();

// ==========================================
// 2. PROSES PENANGANAN FORM SUBMIT (UPDATE DATA)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $type_id = $_POST['account_type_id'];
    $status  = $_POST['status'];
    $id_type = $_POST['identification_type'];
    $id_num  = $_POST['identification_number'];

    // Pengecekan apakah input password diisi atau dikosongkan oleh pengguna
    if (!empty(trim($_POST['password']))) {
        // Jika password diisi, lakukan hashing password baru menggunakan PASSWORD_DEFAULT
        $pass = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        
        // Kueri pembaruan data dengan menyertakan password baru
        $stmtUpdate = $conn->prepare("UPDATE accounts SET name=?, email=?, password=?, account_type_id=?, status=?, identification_number=?, identification_type=? WHERE id=?");
        $stmtUpdate->execute([$name, $email, $pass, $type_id, $status, $id_num, $id_type, $id]);
    } else {
        // Jika password dikosongkan, perbarui data lainnya tanpa mengubah password yang lama
        $stmtUpdate = $conn->prepare("UPDATE accounts SET name=?, email=?, account_type_id=?, status=?, identification_number=?, identification_type=? WHERE id=?");
        $stmtUpdate->execute([$name, $email, $type_id, $status, $id_num, $id_type, $id]);
    }

    // Setelah pembaruan berhasil, arahkan kembali ke halaman manajemen akun utama
    header('Location: ../accounts.php');
    exit;
}

// Memuat komponen tata letak (header dan sidebar dengan penyesuaian direktori folder)
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
?>

<!-- ========================================== -->
<!-- 3. ANTARMUKA / FORM EDIT AKUN               -->
<!-- ========================================== -->
<div class="container-fluid" style="max-width: 700px;">
    <h3 class="fw-bold mb-4">Edit Akun</h3>

    <div class="card border-0 shadow-sm p-4">
        <form action="" method="POST">
            <!-- Input Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($account['name']); ?>" required>
            </div>
            
            <!-- Input Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($account['email']); ?>" required>
            </div>
            
            <!-- Input Password (Opsional) -->
            <div class="mb-3">
                <label class="form-label">Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            
            <!-- Dropdown Pilihan Tipe Akun (Berelasi dengan tabel account_type) -->
            <div class="mb-3">
                <label class="form-label">Tipe Akun</label>
                <select name="account_type_id" class="form-select" required>
                    <?php foreach ($accountTypes as $t): ?>
                        <option value="<?= $t['id']; ?>" <?= ($account['account_type_id'] == $t['id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($t['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Kolom Gabungan Jenis ID dan Nomor ID -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Jenis ID</label>
                    <select name="identification_type" class="form-select">
                        <option value="NIM" <?= ($account['identification_type'] === 'NIM') ? 'selected' : ''; ?>>NIM</option>
                        <option value="NIP" <?= ($account['identification_type'] === 'NIP') ? 'selected' : ''; ?>>NIP</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nomor ID</label>
                    <input type="text" name="identification_number" class="form-control" value="<?= htmlspecialchars($account['identification_number']); ?>">
                </div>
            </div>
            
            <!-- Dropdown Pilihan Status Akun (Aktif / Nonaktif) -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?= ($account['status'] === 'active') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="inactive" <?= ($account['status'] === 'inactive') ? 'selected' : ''; ?>>Nonaktif</option>
                </select>
            </div>
            
            <!-- Tombol Aksi Form -->
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="../accounts.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php 
// Memuat komponen footer
require_once '../layouts/footer.php'; 
?>