<!-- ========================================== -->
<!-- 1. KOMPONEN SIDEBAR KIRI NAVIGASI         -->
<!-- ========================================== -->
<!-- Checkbox tersembunyi (hidden checkbox) untuk mengontrol status buka/tutup sidebar secara responsif -->
<input type="checkbox" id="sidebar-toggle-checkbox" class="d-none">

<div class="sidebar">
    <!-- Brand / Logo Aplikasi di Sidebar -->
    <div class="brand">
        <span class="badge bg-primary p-3 rounded-3"><i class="bi bi-shield-lock-fill"></i></span>
        <span>Manajemen Akun</span>
    </div>

    <!-- Menu Navigasi Utama -->
    <ul class="nav flex-column">
        <!-- Menu Navigasi ke Halaman Akun -->
        <li class="nav-item">
            <a href="accounts.php" class="nav-link active">
                <i class="bi bi-people"></i> Akun
            </a>
        </li>
        <!-- Menu Navigasi ke Halaman Tipe Akun -->
        <li class="nav-item">
            <a href="<?= BASE_URL; ?>/account_type.php" class="nav-link">
                <i class="bi bi-person-badge"></i> Tipe Akun
            </a>
        </li>
        <!-- Menu Navigasi ke Halaman Jenis Aksi -->
        <li class="nav-item">
            <a href="<?= BASE_URL; ?>/actions.php" class="nav-link">
                <i class="bi bi-lightning"></i> Jenis Aksi
            </a>
        </li>
    </ul>
</div>

<!-- ========================================== -->
<!-- 2. WRAPPER KANAN & TOP NAVBAR             -->
<!-- ========================================== -->
<!-- Wrapper Kanan (Mengatur tata letak area konten utama agar bergeser rapi dari sidebar) -->
<div class="main-wrapper">
    
    <!-- Top Navbar di bagian Kanan Atas -->
    <div class="top-navbar">
        <!-- Tombol Hamburger untuk Toggle Sidebar (Memicu checkbox di atas) -->
        <label for="sidebar-toggle-checkbox" id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3 mb-0" style="cursor: pointer;">
             <i class="bi bi-list"></i>
        </label>
        
        <!-- Informasi Profil Pengguna yang Sedang Login -->
        <div class="user-profile">
            <div class="name">Asna Qonita</div>
            <div class="email">admin@pnj.ac.id</div>
        </div>

        <!-- Tombol Logout untuk Mengakhiri Sesi -->
        <a href="<?= BASE_URL; ?>/logout.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

    <!-- ========================================== -->
    <!-- 3. PEMBUKA AREA KONTEN UTAMA              -->
    <!-- ========================================== -->
    <div class="main-content">