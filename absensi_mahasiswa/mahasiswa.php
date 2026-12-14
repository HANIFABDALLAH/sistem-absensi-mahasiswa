<?php
// Panggil file konfigurasi dan autentikasi
require_once('includes/auth.php');
require_once('confiq/database.php');

$pageTitle = "Data Mahasiswa";
require_once('includes/header.php');

// Ambil data mahasiswa dari database
try {
    $stmt = $pdo->query("SELECT * FROM mahasiswa");
    $data_mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $data_mahasiswa = [];
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Data Mahasiswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Mahasiswa</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-table me-1"></i>
                Daftar Mahasiswa
            </div>
            <!-- Tombol Tambah Mahasiswa -->
            <a href="mahasiswa_tambah.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Mahasiswa
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data_mahasiswa)): ?>
                            <?php $no = 1; foreach ($data_mahasiswa as $row): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nim'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['nama'] ?? ''); ?></td>
                                    <td>
                                        <a href="mahasiswa_edit.php?id=<?= $row['id'] ?? ''; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="mahasiswa_hapus.php?id=<?= $row['id'] ?? ''; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data mahasiswa.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once('includes/footer.php');
?>