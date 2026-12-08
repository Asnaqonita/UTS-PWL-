<?php
// ==========================================
// 1. INISIASI & PENGHANCURAN SESI (LOGOUT)
// ==========================================
session_start(); // Memulai sesi aktif yang sedang berjalan

session_destroy(); // Menghancurkan seluruh data sesi (menghapus user_id, user_name, dll.)

// ==========================================
// 2. REDIREKSI KE HALAMAN LOGIN
// ==========================================
// Mengalihkan pengguna kembali ke halaman login setelah sesi berhasil diakhiri
header('Location: login.php');
exit;
?>