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
// 3. PROSES SOFT DELETE DATA
// ==========================================
if ($id) {
    // Soft Delete: Tidak menghapus baris dari database secara permanen, 
    // melainkan memperbarui kolom deleted_at dengan waktu saat ini (NOW())
    $stmt = $conn->prepare("UPDATE account_type SET deleted_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
}

// ==========================================
// 4. REDIREKSI KEMBALI KE HALAMAN UTAMA
// ==========================================
// Setelah proses soft delete selesai, arahkan kembali pengguna ke halaman manajemen tipe akun
header('Location: ../account_type.php');
exit;
?>