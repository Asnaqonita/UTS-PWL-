<?php
// ==========================================
// 1. KONFIGURASI KREDENSIAL DATABASE
// ==========================================
$host    = 'localhost';                    // Alamat server database (lokal)
$db_name = 'pbl_ti_2025_3b_asnaqonita';     // Nama database sesuai ketentuan format UTS
$user    = 'root';                         // Username database (default XAMPP)
$pass    = '';                             // Password database (default kosong)

// ==========================================
// 2. INISIASI KONEKSI MENGGUNAKAN PDO
// ==========================================
try {
    // Membuat objek koneksi PDO dengan charset utf8mb4 untuk mendukung berbagai karakter teks
    $conn = new PDO("mysql:host={$host};dbname={$db_name};charset=utf8mb4", $user, $pass);
    
    // Mengatur mode error PDO menjadi Exception agar penanganan kesalahan lebih akurat
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Mengatur mode fetch default menjadi associative array (FETCH_ASSOC) agar data mudah dipanggil
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Menampilkan pesan error jika koneksi ke database gagal
    die('Koneksi Gagal: ' . $e->getMessage());
}

// ==========================================
// 3. DEFINISI KONSTANTA URL APLIKASI
// ==========================================
// Menetapkan base path URL agar penulisan tautan direktori file di dalam view/layout lebih konsisten
define('BASE_URL', 'http://localhost/pwl_uts_asna');
?>