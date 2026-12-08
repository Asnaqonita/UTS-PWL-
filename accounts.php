<?php
// ==========================================
// 1. INISIASI SESI & KONEKSI DATABASE
// ==========================================
session_start();
// Memeriksa apakah pengguna sudah login. Jika belum, lempar kembali ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'koneksi.php';

// ==========================================
// 2. PENANGKAPAN PARAMETER PENCARIAN (SEARCH)
// ==========================================
$search = $_GET['q'] ?? '';

// ==========================================
// 3. LOGIKA KUERI SQL (DENGAN / TANPA PENCARIAN)
// ==========================================
if (!empty($search)) {
    // Kueri jika kotak pencarian diisi: Menggunakan LEFT JOIN dan Prepared Statements untuk keamanan (mencegah SQL Injection)
    $query = "SELECT accounts.*, account_type.name AS role_name 
              FROM accounts 
              LEFT JOIN account_type ON accounts.account_type_id = account_type.id 
              WHERE accounts.deleted_at IS NULL 
              AND (
                  accounts.name LIKE ? 
                  OR accounts.email LIKE ? 
                  OR accounts.identification_number LIKE ? 
                  OR account_type.name LIKE ?
              ) 
              ORDER BY accounts.created_at DESC";
              
    $stmt = $conn->prepare($query);
    $searchTerm = "%$search%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
} else {
    // Kueri default: Menampilkan seluruh data akun aktif (kondisi deleted_at IS NULL untuk menerapkan Soft Delete)
    $query = "SELECT accounts.*, account_type.name AS role_name 
              FROM accounts 
              LEFT JOIN account_type ON accounts.account_type_id = account_type.id 
              WHERE accounts.deleted_at IS NULL 
              ORDER BY accounts.created_at DESC";
              
    $stmt = $conn->query($query);
}

// Mengambil seluruh hasil data query ke dalam bentuk array
$accounts = $stmt->fetchAll();

// Memuat komponen tata letak (header dan sidebar)
require_once 'layouts/header.php';
require_once 'layouts/sidebar.php';
?>

<!-- ========================================== -->
<!-- 4. ANTARMUKA / TAMPILAN HALAMAN (UI)          -->
<!-- ========================================== -->

<!-- Judul Halaman & Tombol Tambah Akun -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold m-0" style="color: #2b2d42;">Manajemen Akun</h3>
    <a href="<?= BASE_URL; ?>/actions_account/tambah.php" class="btn btn-primary px-3 py-2 fw-medium" style="background-color: #2563eb; border: none;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Akun
    </a>
</div>

<!-- Form Pencarian (Search Input) -->
<form action="" method="GET">
    <div class="input-group bg-white rounded-3 shadow-sm p-1 border mb-3">
        <span class="input-group-text bg-transparent border-0 text-muted ps-3">
            <i class="bi bi-search"></i>
        </span>
        <input type="text" 
               name="q" 
               class="form-control border-0 shadow-none" 
               placeholder="Cari nama, email, identitas, atau tipe akun..." 
               value="<?= htmlspecialchars($search); ?>">
        <button class="btn btn-outline-primary border-0 fw-medium px-4" type="submit">Cari</button>
    </div>
</form>

<!-- Tabel Daftar Data Akun -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Identitas</th>
                    <th>Tipe Akun</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($accounts) > 0): ?>
                    <?php foreach ($accounts as $acc): ?>
                    <tr>
                        <!-- htmlspecialchars() digunakan untuk mencegah celah keamanan XSS -->
                        <td class="fw-medium"><?= htmlspecialchars($acc['name']); ?></td>
                        <td><?= htmlspecialchars($acc['email']); ?></td>
                        <td>
                            <!-- Menampilkan badge jenis identitas (NIM/NIP) beserta nomornya -->
                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($acc['identification_type'] ?? 'NIP'); ?></span> 
                            <?= htmlspecialchars($acc['identification_number'] ?? '-'); ?>
                        </td>
                        <td><?= htmlspecialchars($acc['role_name'] ?? '-'); ?></td>
                        <td>
                            <!-- Pengecekan status aktif/nonaktif akun -->
                            <?php if (($acc['status'] ?? 'active') === 'active'): ?>
                                <span class="badge bg-success-subtle text-success px-2 py-1">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger px-2 py-1">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <!-- Tombol Edit -->
                            <a href="<?= BASE_URL; ?>/actions_account/edit.php?id=<?= $acc['id']; ?>" class="btn btn-sm btn-warning text-white me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <!-- Tombol Hapus (Memicu Soft Delete) dengan konfirmasi JavaScript -->
                            <a href="<?= BASE_URL; ?>/actions_account/hapus.php?id=<?= $acc['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus akun ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Kondisi jika data tidak ditemukan / kosong -->
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data akun yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Memuat komponen footer
require_once 'layouts/footer.php'; 
?>