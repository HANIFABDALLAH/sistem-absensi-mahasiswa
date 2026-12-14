<?php
require_once('includes/auth.php');
require_once('confiq/database.php');

$error = '';

// Ambil daftar mahasiswa untuk pilihan dropdown
try {
    $stmt_mhs = $pdo->query("SELECT id, nim, nama FROM mahasiswa ORDER BY nama ASC");
    $daftar_mhs = $stmt_mhs->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $daftar_mhs = [];
}

// Ambil daftar mata kuliah untuk pilihan dropdown
try {
    $stmt_mk = $pdo->query("SELECT id, kode_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk ASC");
    $daftar_mk = $stmt_mk->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $daftar_mk = [];
}

// Proses simpan absensi
if (isset($_POST['submit'])) {
    $mahasiswa_id = $_POST['mahasiswa_id'] ?? '';
    $mata_kuliah_id = $_POST['mata_kuliah_id'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $status = $_POST['status'] ?? '';

    if (!empty($mahasiswa_id) && !empty($mata_kuliah_id) && !empty($tanggal) && !empty($status)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO absensi (mahasiswa_id, mata_kuliah_id, tanggal, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$mahasiswa_id, $mata_kuliah_id, $tanggal, $status]);
            
            header("Location: absensi.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal menyimpan absensi: " . $e->getMessage();
        }
    } else {
        $error = "Semua kolom wajib diisi!";
    }
}

$pageTitle = "Input Absensi";
require_once('includes/header.php');
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Input Absensi Mahasiswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="absensi.php">Absensi</a></li>
        <li class="breadcrumb-item active">Input Absensi</li>
    </ol>
    
    <div class="card mb-4 col-md-8">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i> Form Kehadiran
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                </div>

                <!-- Pilihan Mata Kuliah -->
                <div class="mb-3">
                    <label for="mata_kuliah_id" class="form-label">Pilih Mata Kuliah</label>
                    <select class="form-select" id="mata_kuliah_id" name="mata_kuliah_id" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach ($daftar_mk as $mk): ?>
                            <option value="<?= $mk['id']; ?>">
                                <?= htmlspecialchars($mk['kode_mk'] . ' - ' . $mk['nama_mk']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="mahasiswa_id" class="form-label">Pilih Mahasiswa</label>
                    <select class="form-select" id="mahasiswa_id" name="mahasiswa_id" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        <?php foreach ($daftar_mhs as $mhs): ?>
                            <option value="<?= $mhs['id']; ?>">
                                <?= htmlspecialchars($mhs['nim'] . ' - ' . $mhs['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Kehadiran</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpa">Alpa</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Simpan Absensi</button>
                <a href="absensi.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php
require_once('includes/footer.php');
?>