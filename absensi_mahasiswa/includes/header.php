<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Informasi Absensi Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="/absensi_mahasiswa/assets/style.css?v=4">
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>

            <div>
                <h5>Absensi</h5>
                <span>Mahasiswa</span>
            </div>
        </div>

        <!-- MENU -->
        <div class="sidebar-menu">

            <a href="dashboard.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="mahasiswa.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'mahasiswa.php' || basename($_SERVER['PHP_SELF']) == 'mahasiswa_tambah.php' || basename($_SERVER['PHP_SELF']) == 'mahasiswa_edit.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Data Mahasiswa</span>
            </a>

            <!-- Menu Mata Kuliah yang Ditambahkan -->
            <a href="mata_kuliah.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'mata_kuliah.php' || basename($_SERVER['PHP_SELF']) == 'tambah_matkul.php') ? 'active' : ''; ?>">
                <i class="fas fa-book"></i>
                <span>Mata Kuliah</span>
            </a>

            <a href="absensi.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'absensi.php' || basename($_SERVER['PHP_SELF']) == 'tambah_absensi.php') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i>
                <span>Absensi</span>
            </a>

            <a href="laporan.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'laporan.php') ? 'active' : ''; ?>">
                <i class="fas fa-file-lines"></i>
                <span>Laporan</span>
            </a>

            <div class="sidebar-divider"></div>

            <a href="logout.php">
                <i class="fas fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

        <!-- QUOTE -->
        <div class="sidebar-quote">
            <i class="fas fa-quote-left"></i>
            <p>Disiplin hari ini, prestasi esok hari.</p>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <div class="top-header">
            <div>
                <h4>Sistem Informasi Absensi Mahasiswa</h4>
                <small>Selamat datang di halaman administrator</small>
            </div>

            <div class="admin-profile">
                <i class="fas fa-user-circle"></i>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin Sistem</small>
                </div>
            </div>
        </div>