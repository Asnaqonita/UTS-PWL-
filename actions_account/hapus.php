<?php
// ==========================================
// 1. KONEKSI DATABASE
// ==========================================
session_start();
// Memeriksa apakah pengguna sudah login. Jika belum, arahkan kembali ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../koneksi.php';

// ==========================================
// 2. MENGAMBIL PARAMETER ID DARI URL
// ==========================================
$id = $_GET['id'] ?? '';

// ==========================================
// 3. PROSES SOFT DELETE DATA AKUN
// ==========================================
if (!empty($id)) {
    // Soft Delete: Memperbarui kolom deleted_at dengan waktu saat ini (NOW()) 
    // agar data tidak terhapus permanen dari database namun disembunyikan dari tampilan sistem
    $stmt = $conn->prepare("UPDATE accounts SET deleted_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
}

// ==========================================
// 4. REDIREKSI KEMBALI KE HALAMAN UTAMA
// ==========================================
// Mengarahkan kembali pengguna ke halaman manajemen akun setelah proses penghapusan selesai
header('Location: index.php'); // Catatan: pastikan mengarah ke 'index.php' atau '../accounts.php' sesuai struktur direktori file utamamu
exit;
?>