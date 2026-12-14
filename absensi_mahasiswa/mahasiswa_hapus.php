<?php
require_once('includes/auth.php');
require_once('confiq/database.php');

$id = $_GET['id'] ?? '';

if (!empty($id)) {
    try {
        // 1. Hapus terlebih dahulu riwayat absensi yang terikat dengan mahasiswa ini
        // (Agar tidak terkena batasan foreign key constraint / relasi database)
        $stmt_absensi = $pdo->prepare("DELETE FROM absensi WHERE mahasiswa_id = ?");
        $stmt_absensi->execute([$id]);

        // 2. Setelah data relasi terhapus, hapus data mahasiswanya
        $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
        $stmt->execute([$id]);

        // Berhasil, kembalikan ke halaman mahasiswa dengan pesan sukses (opsional)
        header("Location: mahasiswa.php?status=sukses");
        exit();

    } catch (PDOException $e) {
        // Jika masih gagal, tampilkan pesan errornya di layar agar kita tahu kendalanya
        echo "<script>alert('Gagal menghapus data! Pesan Error: " . addslashes($e->getMessage()) . "'); window.location='mahasiswa.php';</script>";
        exit();
    }
} else {
    header("Location: mahasiswa.php");
    exit();
}
?>