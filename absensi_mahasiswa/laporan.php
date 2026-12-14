<?php
// Panggil file konfigurasi dan autentikasi
require_once('includes/auth.php');
require_once('confiq/database.php');

// Ambil rekap data absensi per mahasiswa
try {
    $query = "SELECT m.nim, m.nama, 
                SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN a.status = 'Izin' THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN a.status = 'Sakit' THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN a.status = 'Alpa' THEN 1 ELSE 0 END) as total_alpa
              FROM mahasiswa m
              LEFT JOIN absensi a ON m.id = a.mahasiswa_id
              GROUP BY m.id, m.nim, m.nama
              ORDER BY m.nama ASC";
    $stmt = $pdo->query($query);
    $rekap_laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $rekap_laporan = [];
}

$pageTitle = "Laporan Kehadiran";
require_once('includes/header.php');
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Laporan Rekapitulasi Absensi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Laporan</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-file-alt me-1"></i>
                Rekap Total Kehadiran Mahasiswa
            </div>
            <!-- Tombol Cetak / Print -->
            <button onclick="window.print()" class="btn btn-success btn-sm">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpa</th>
                            <th>Total Pertemuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rekap_laporan)): ?>
                            <?php $no = 1; foreach ($rekap_laporan as $row): ?>
                                <?php 
                                    $total_pertemuan = $row['total_hadir'] + $row['total_izin'] + $row['total_sakit'] + $row['total_alpa'];
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nim']); ?></td>
                                    <td><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><span class="badge bg-success"><?= $row['total_hadir']; ?></span></td>
                                    <td><span class="badge bg-warning text-dark"><?= $row['total_izin']; ?></span></td>
                                    <td><span class="badge bg-info text-dark"><?= $row['total_sakit']; ?></span></td>
                                    <td><span class="badge bg-danger"><?= $row['total_alpa']; ?></span></td>
                                    <td><strong><?= $total_pertemuan; ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data laporan untuk ditampilkan.</td>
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