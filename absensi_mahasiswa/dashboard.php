<?php
require_once('includes/auth.php');
require_once('confiq/database.php');

$pageTitle = "Dashboard";

// Ambil total seluruh mahasiswa menggunakan PDO
$stmt_mhs = $pdo->query("SELECT COUNT(*) FROM mahasiswa");
$total = $stmt_mhs->fetchColumn();

// Kueri statistik absensi hari ini menggunakan PDO
$stmt_hadir = $pdo->query("SELECT COUNT(*) FROM absensi WHERE DATE(tanggal) = CURDATE() AND LOWER(status) = 'hadir'");
$hadir = $stmt_hadir->fetchColumn();

$stmt_izin = $pdo->query("SELECT COUNT(*) FROM absensi WHERE DATE(tanggal) = CURDATE() AND (LOWER(status) LIKE '%izin%' OR LOWER(status) LIKE '%ijin%')");
$izin = $stmt_izin->fetchColumn();

$stmt_sakit = $pdo->query("SELECT COUNT(*) FROM absensi WHERE DATE(tanggal) = CURDATE() AND LOWER(status) LIKE '%sakit%'");
$sakit = $stmt_sakit->fetchColumn();

$stmt_alpa = $pdo->query("SELECT COUNT(*) FROM absensi WHERE DATE(tanggal) = CURDATE() AND LOWER(status) = 'alpa'");
$alpa = $stmt_alpa->fetchColumn();

require_once('includes/header.php');

// Data array untuk ditampilkan ke kartu statistik
$data = [
    [
        "nama" => "Total Mahasiswa",
        "jumlah" => $total,
        "icon" => "👥",
        "warna" => "blue",
        "keterangan" => "Seluruh mahasiswa",
        "link" => "mahasiswa.php"
    ],
    [
        "nama" => "Hadir Hari Ini",
        "jumlah" => $hadir,
        "icon" => "✅",
        "warna" => "green",
        "keterangan" => "Mahasiswa hadir",
        "link" => "absensi.php"
    ],
    [
        "nama" => "Izin Hari Ini",
        "jumlah" => $izin,
        "icon" => "📄",
        "warna" => "orange",
        "keterangan" => "Mahasiswa izin",
        "link" => "absensi.php"
    ],
    [
        "nama" => "Sakit Hari Ini",
        "jumlah" => $sakit,
        "icon" => "❤️",
        "warna" => "red",
        "keterangan" => "Mahasiswa sakit",
        "link" => "absensi.php"
    ],
    [
        "nama" => "Alpa Hari Ini",
        "jumlah" => $alpa,
        "icon" => "⚠️",
        "warna" => "purple",
        "keterangan" => "Mahasiswa alpa",
        "link" => "absensi.php"
    ]
];
?>

<div class="container-fluid px-4">
    <h1 class="mt-4 mb-3">Dashboard Mahasiswa</h1>
    
    <!-- BANNER TANGGAL & TOMBOL REFRESH -->
    <div class="d-flex align-items-center justify-content-between mb-4 p-4 bg-white shadow-sm rounded border-start border-primary border-4">
        <div>
            <p class="mb-1 text-muted">Selamat datang kembali di Sistem Informasi Absensi! 👋</p>
            <h4 class="mb-0 text-dark fw-bold">
                <i class="fas fa-calendar-alt text-primary me-2"></i>
                <?php 
                date_default_timezone_set('Asia/Jakarta');
                $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
                $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
                echo $hari[date('w')] . ', ' . date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');
                ?>
            </h4>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-primary px-3 py-2 shadow-sm text-decoration-none">
                <i class="fas fa-sync-alt me-1"></i> Refresh Data
            </a>
        </div>
    </div>

    <!-- STATISTIK KARTU -->
    <div class="row g-4 mb-4">
        <?php foreach ($data as $item): ?>
            <div class="col-xl-4 col-md-6 mb-4">
                <a href="<?= $item['link']; ?>" class="text-decoration-none">
                    <div class="stat-card <?= $item['warna']; ?>">
                        <div class="stat-icon">
                            <?= $item['icon']; ?>
                        </div>
                        <div class="stat-content">
                            <h6><?= $item['nama']; ?></h6>
                            <h2><?= $item['jumlah']; ?></h2>
                            <small><?= $item['keterangan']; ?></small>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- GRAFIK STATISTIK KEHADIRAN (CHART.JS) - VERSI ESTETIK & PROPOSIONAL -->
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-dark">
                        <i class="fas fa-chart-bar text-primary me-2"></i> Grafik Rekapitulasi Kehadiran Hari Ini
                    </h5>
                    <span class="badge bg-light text-muted px-3 py-2 rounded-pill fw-normal">Real-time Data</span>
                </div>
                <div class="card-body px-4 pb-4">
                    <div style="height: 250px; width: 100%;">
                        <canvas id="absensiChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT CHART.JS DENGAN EFEK GRADIENT & CUSTOM STYLE -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('absensiChart').getContext('2d');

    // Membuat efek gradien warna untuk setiap batang grafik
    const gradientHadir = ctx.createLinearGradient(0, 0, 0, 250);
    gradientHadir.addColorStop(0, 'rgba(40, 199, 111, 0.9)');
    gradientHadir.addColorStop(1, 'rgba(40, 199, 111, 0.2)');

    const gradientIzin = ctx.createLinearGradient(0, 0, 0, 250);
    gradientIzin.addColorStop(0, 'rgba(255, 159, 67, 0.9)');
    gradientIzin.addColorStop(1, 'rgba(255, 159, 67, 0.2)');

    const gradientSakit = ctx.createLinearGradient(0, 0, 0, 250);
    gradientSakit.addColorStop(0, 'rgba(234, 84, 85, 0.9)');
    gradientSakit.addColorStop(1, 'rgba(234, 84, 85, 0.2)');

    const gradientAlpa = ctx.createLinearGradient(0, 0, 0, 250);
    gradientAlpa.addColorStop(0, 'rgba(115, 103, 240, 0.9)');
    gradientAlpa.addColorStop(1, 'rgba(115, 103, 240, 0.2)');

    const absensiChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: [<?= $hadir; ?>, <?= $izin; ?>, <?= $sakit; ?>, <?= $alpa; ?>],
                backgroundColor: [gradientHadir, gradientIzin, gradientSakit, gradientAlpa],
                borderColor: [
                    '#28c76f',
                    '#ff9f43',
                    '#ea5455',
                    '#7367f0'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(30, 41, 59, 0.9)',
                    titleFont: { family: 'Poppins', size: 14 },
                    bodyFont: { family: 'Poppins', size: 13 },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { family: 'Poppins' }
                    },
                    grid: {
                        color: 'rgba(200, 200, 200, 0.15)',
                        borderDash: [5, 5]
                    }
                },
                x: {
                    ticks: {
                        font: { family: 'Poppins', weight: '600' }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<?php
require_once('includes/footer.php');
?>