<?php
session_start();
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}
require_once('confiq/database.php');

$pesan_error = "";

// Proses Simpan Data Mata Kuliah
if (isset($_POST['simpan'])) {
    $kode_mk = trim($_POST['kode_mk']);
    $nama_mk = trim($_POST['nama_mk']);
    $sks = trim($_POST['sks']);
    $dosen_pengampu = trim($_POST['dosen_pengampu']);

    if (empty($kode_mk) || empty($nama_mk) || empty($sks)) {
        $pesan_error = "Kode MK, Nama Mata Kuliah, dan SKS wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, dosen_pengampu) VALUES (?, ?, ?, ?)");
            $stmt->execute([$kode_mk, $nama_mk, $sks, $dosen_pengampu]);
            
            echo "<script>alert('Mata kuliah berhasil ditambahkan!'); window.location='mata_kuliah.php';</script>";
            exit;
        } catch (PDOException $e) {
            $pesan_error = "Gagal menyimpan: Kode MK mungkin sudah terdaftar (" . $e->getMessage() . ")";
        }
    }
}

$pageTitle = "Tambah Mata Kuliah";
require_once('includes/header.php');
?>

<div class="container-fluid px-4">
    <h1 class="mt-4 mb-3">Tambah Mata Kuliah</h1>
    
    <!-- Breadcrumb Navigasi -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white p-3 rounded-3 shadow-sm">
            <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="mata_kuliah.php" class="text-decoration-none">Mata Kuliah</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Mata Kuliah</li>
        </ol>
    </nav>

    <div class="row justify-content-center mb-5">
        <div class="col-xl-8">
            
            <!-- Alert Error jika ada -->
            <?php if($pesan_error != ""): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <strong>Error!</strong> <?php echo $pesan_error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Card Form Utama -->
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white py-3 px-4 d-flex align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-book-medical me-2"></i> Form Tambah Mata Kuliah
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        
                        <!-- Kode MK -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Kode Mata Kuliah <span class="text-danger">*</span></label>
                            <input type="text" name="kode_mk" class="form-control py-2 rounded-3" placeholder="Contoh: IF101" required>
                        </div>

                        <!-- Nama Mata Kuliah -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Nama Mata Kuliah <span class="text-danger">*</span></label>
                            <input type="text" name="nama_mk" class="form-control py-2 rounded-3" placeholder="Contoh: Pemrograman Web" required>
                        </div>

                        <!-- SKS -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Jumlah SKS <span class="text-danger">*</span></label>
                            <input type="number" name="sks" class="form-control py-2 rounded-3" placeholder="Contoh: 3" min="1" max="6" required>
                        </div>

                        <!-- Dosen Pengampu -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Dosen Pengampu</label>
                            <input type="text" name="dosen_pengampu" class="form-control py-2 rounded-3" placeholder="Contoh: Dr. Nama Dosen, M.Kom (Opsional)">
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <a href="mata_kuliah.php" class="btn btn-light px-4 py-2 rounded-pill text-secondary fw-semibold border">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" name="simpan" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-semibold">
                                <i class="fas fa-save me-1"></i> Simpan Mata Kuliah
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
require_once('includes/footer.php');
?>