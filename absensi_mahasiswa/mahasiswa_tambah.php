<?php
// Panggil file konfigurasi dan autentikasi
require_once('includes/auth.php');
require_once('confiq/database.php');

$error = '';
$sukses = '';

// Jika tombol simpan ditekan
if (isset($_POST['submit'])) {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);

    if (!empty($nim) && !empty($nama)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama) VALUES (?, ?)");
            $stmt->execute([$nim, $nama]);
            
            // Redirect kembali ke halaman data mahasiswa setelah berhasil
            header("Location: mahasiswa.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    } else {
        $error = "NIM dan Nama tidak boleh kosong!";
    }
}

$pageTitle = "Tambah Mahasiswa";
require_once('includes/header.php');
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Mahasiswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="mahasiswa.php">Data Mahasiswa</a></li>
        <li class="breadcrumb-item active">Tambah Mahasiswa</li>
    </ol>
    
    <div class="card mb-4 col-md-6">
        <div class="card-header">
            <i class="fas fa-user-plus me-1"></i> Form Tambah Mahasiswa
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
                <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php
require_once('includes/footer.php');
?>