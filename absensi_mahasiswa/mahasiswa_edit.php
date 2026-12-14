<?php
require_once('includes/auth.php');
require_once('confiq/database.php');

$error = '';
$id = $_GET['id'] ?? '';

if (empty($id)) {
    header("Location: mahasiswa.php");
    exit();
}

// Ambil data mahasiswa berdasarkan ID
try {
    $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
    $mhs = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$mhs) {
        header("Location: mahasiswa.php");
        exit();
    }
} catch (PDOException $e) {
    header("Location: mahasiswa.php");
    exit();
}

// Proses update data
if (isset($_POST['submit'])) {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);

    if (!empty($nim) && !empty($nama)) {
        try {
            $stmt = $pdo->prepare("UPDATE mahasiswa SET nim = ?, nama = ? WHERE id = ?");
            $stmt->execute([$nim, $nama, $id]);
            
            header("Location: mahasiswa.php");
            exit();
        } catch (PDOException $e) {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    } else {
        $error = "NIM dan Nama tidak boleh kosong!";
    }
}

$pageTitle = "Edit Mahasiswa";
require_once('includes/header.php');
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Data Mahasiswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="mahasiswa.php">Data Mahasiswa</a></li>
        <li class="breadcrumb-item active">Edit Mahasiswa</li>
    </ol>
    
    <div class="card mb-4 col-md-6">
        <div class="card-header">
            <i class="fas fa-user-edit me-1"></i> Form Edit Mahasiswa
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="<?= htmlspecialchars($mhs['nim']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($mhs['nama']); ?>" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php
require_once('includes/footer.php');
?>