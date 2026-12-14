<?php
// Panggil file konfigurasi dan autentikasi
require_once('includes/auth.php');
require_once('confiq/database.php');

$pageTitle = "Data Absensi";
require_once('includes/header.php');

// Ambil data absensi dari database dengan menggabungkan tabel mahasiswa dan mata_kuliah
try {
    $query = "SELECT absensi.*, mahasiswa.nama, mahasiswa.nim, mata_kuliah.nama_mk, mata_kuliah.kode_mk 
              FROM absensi 
              JOIN mahasiswa ON absensi.mahasiswa_id = mahasiswa.id 
              JOIN mata_kuliah ON absensi.mata_kuliah_id = mata_kuliah.id 
              ORDER BY absensi.tanggal DESC, absensi.id DESC";
    $stmt = $pdo->query($query);
    $data_absensi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $data_absensi = [];
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Rekap Absensi Mahasiswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Absensi</li>
    </ol>
    
    <div class="card mb-4 shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="m-0 fw-bold text-dark">
                <i class="fas fa-calendar-check text-primary me-2"></i> Daftar Kehadiran Mahasiswa
            </h5>
            <!-- Tombol Input Absensi -->
            <a href="tambah_absensi.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-semibold">
                <i class="fas fa-plus me-1"></i> Input Absensi
            </a>
        </div>
        <div class="card-body px-4 py-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border" width="100%" cellspacing="0">
                    <thead class="table-light text-center">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Mata Kuliah</th>
                            <th class="py-3">NIM</th>
                            <th class="py-3">Nama Mahasiswa</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data_absensi)): ?>
                            <?php $no = 1; foreach ($data_absensi as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['tanggal'] ?? ''); ?></td>
                                    <td>
                                        <span class="fw-semibold"><?= htmlspecialchars($row['nama_mk'] ?? ''); ?></span> 
                                        <small class="text-muted">(<?= htmlspecialchars($row['kode_mk'] ?? ''); ?>)</small>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($row['nim'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['nama'] ?? ''); ?></td>
                                    <td class="text-center">
                                        <?php 
                                            $status = $row['status'] ?? '';
                                            $badgeClass = 'bg-secondary';
                                            if ($status == 'Hadir') $badgeClass = 'bg-success';
                                            elseif ($status == 'Izin') $badgeClass = 'bg-warning text-dark';
                                            elseif ($status == 'Sakit') $badgeClass = 'bg-info text-dark';
                                            elseif ($status == 'Alpa') $badgeClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badgeClass; ?> px-3 py-2 rounded-pill"><?= $status; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="hapus_absensi.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm px-3 rounded-pill fw-semibold" onclick="return confirm('Yakin ingin menghapus data absensi ini?')">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data absensi atau tabel belum terhubung dengan mata kuliah.</td>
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