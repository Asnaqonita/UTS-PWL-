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

// ==========================================
// 2. MENGAMBIL PARAMETER ID DARI URL
// ==========================================
$id = $_GET['id'] ?? null;

// ==========================================
// 3. PROSES SOFT DELETE DATA JENIS AKSI
// ==========================================
if ($id) {
    // Soft Delete: Memperbarui kolom deleted_at pada tabel actions dengan waktu saat ini (NOW())
    // agar data disembunyikan dari sistem tanpa menghapusnya secara permanen dari basis data
    $stmt = $conn->prepare("UPDATE actions SET deleted_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
}

// ==========================================
// 4. REDIREKSI KEMBALI KE HALAMAN UTAMA
// ==========================================
// Mengarahkan kembali pengguna ke halaman manajemen jenis aksi setelah proses selesai
header('Location: ../actions.php');
exit;
?>