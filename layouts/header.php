<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun</title>
    
    <!-- ========================================== -->
    <!-- 1. PEMUATAN PUSTAKA CSS & IKON (CDN)      -->
    <!-- ========================================== -->
    <!-- Bootstrap 5 CSS Framework untuk struktur dan komponen antarmuka responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome untuk tambahan variasi ikon universal -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap Icons untuk ikon standar navigasi dan tombol -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- ========================================== -->
    <!-- 2. PEMUATAN Kustom CSS APLIKASI           -->
    <!-- ========================================== -->
    <!-- Memanggil file stylesheet kustom (*style.css*) menggunakan konstanta BASE_URL -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/style.css">
</head>
<body>