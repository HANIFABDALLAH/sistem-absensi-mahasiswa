<?php
// Panggil file konfigurasi dan autentikasi
require_once('includes/auth.php');
require_once('confiq/database.php');

$pageTitle = "Data Mata Kuliah";
require_once('includes/header.php');

// Ambil data mata kuliah dari database
try {
    $stmt = $pdo->query("SELECT * FROM mata_kuliah ORDER BY nama_mk ASC");
    $data_matkul = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $data_matkul = [];
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Manajemen Mata Kuliah</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Mata Kuliah</li>
    </ol>
    
    <div class="card mb-4 shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="m-0 fw-bold text-dark">
                <i class="fas fa-book text-primary me-2"></i> Daftar Mata Kuliah
            </h5>
            <!-- Tombol Tambah Mata Kuliah -->
            <a href="tambah_matkul.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-semibold">
                <i class="fas fa-plus me-1"></i> Tambah Mata Kuliah
            </a>
        </div>
        <div class="card-body px-4 py-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border" width="100%" cellspacing="0">
                    <thead class="table-light text-center">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Kode MK</th>
                            <th class="py-3">Nama Mata Kuliah</th>
                            <th class="py-3">SKS</th>
                            <th class="py-3">Dosen Pengampu</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data_matkul)): ?>
                            <?php $no = 1; foreach ($data_matkul as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center fw-bold"><?= htmlspecialchars($row['kode_mk'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['nama_mk'] ?? ''); ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['sks'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['dosen_pengampu'] ?? '-'); ?></td>
                                    <td class="text-center">
                                        <a href="hapus_matkul.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm px-3 rounded-pill fw-semibold" onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data mata kuliah yang ditambahkan.</td>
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