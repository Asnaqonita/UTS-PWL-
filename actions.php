<?php
// ==========================================
// 1. INISIASI SESI & KONEKSI DATABASE
// ==========================================
session_start();
// Validasi sesi: memastikan pengguna sudah login, jika belum diarahkan ke halaman login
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
// Mengambil data yang belum di-soft delete (deleted_at IS NULL)
if (!empty($search)) {
    // Kueri dengan pencarian: Menggunakan prepared statements untuk keamanan dari SQL Injection
    // serta menyaring data berdasarkan kolom name atau description.
    $stmt = $conn->prepare("SELECT * FROM actions WHERE deleted_at IS NULL AND (name LIKE ? OR description LIKE ?) ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    // Kueri default: Menampilkan seluruh data aksi yang aktif
    $stmt = $conn->query("SELECT * FROM actions WHERE deleted_at IS NULL ORDER BY created_at DESC");
}
$actions = $stmt->fetchAll();

// Memuat komponen tata letak (header dan sidebar)
require_once 'layouts/header.php';
require_once 'layouts/sidebar.php';
?>

<!-- ========================================== -->
<!-- 4. ANTARMUKA / TAMPILAN HALAMAN (UI)          -->
<!-- ========================================== -->

<!-- Judul Halaman & Tombol Tambah Jenis Aksi -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold m-0" style="color: #2b2d42;">Manajemen Jenis Aksi</h3>
    <a href="<?= BASE_URL; ?>/actions_act/tambah.php" class="btn btn-primary px-3 py-2 fw-medium" style="background-color: #2563eb; border: none;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jenis Aksi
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
               placeholder="Cari nama atau deskripsi..." 
               value="<?= htmlspecialchars($search); ?>">
        <button class="btn btn-outline-primary border-0 fw-medium px-4" type="submit">Cari</button>
    </div>
</form>

<!-- Tabel Daftar Data Jenis Aksi -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($actions) > 0): ?>
                    <?php $no = 1; foreach ($actions as $act): ?>
                    <tr>
                        <!-- Nomor urut otomatis -->
                        <td><?= $no++; ?></td>
                        
                        <!--htmlspecialchars() digunakan untuk mencegah celah keamanan Cross-Site Scripting (XSS) -->
                        <td class="fw-medium"><?= htmlspecialchars($act['name']); ?></td>
                        <td><?= htmlspecialchars($act['description']); ?></td>
                        <td><?= htmlspecialchars($act['created_at'] ?? '-'); ?></td>
                        
                        <td class="text-center">
                            <!-- Tombol Edit Data Aksi -->
                            <a href="<?= BASE_URL; ?>/actions_act/edit.php?id=<?= $act['id']; ?>" class="btn btn-sm btn-warning text-white me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            <!-- Tombol Hapus (Memicu Soft Delete) dengan konfirmasi JavaScript -->
                            <a href="<?= BASE_URL; ?>/actions_act/hapus.php?id=<?= $act['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus action ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Kondisi jika data tidak ditemukan -->
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data jenis aksi.</td>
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