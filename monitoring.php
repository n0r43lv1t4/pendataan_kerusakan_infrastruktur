<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$page_title = 'Monitoring & Analitik';
include 'header.php';
include 'sidebar.php';

// Stats
$total = 0;
$berat = 0;
$sedang = 0;
$ringan = 0;
$selesai = 0;

$stats = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN tingkat_kerusakan='Berat' THEN 1 ELSE 0 END) as berat,
    SUM(CASE WHEN tingkat_kerusakan='Sedang' THEN 1 ELSE 0 END) as sedang,
    SUM(CASE WHEN tingkat_kerusakan='Ringan' THEN 1 ELSE 0 END) as ringan,
    SUM(CASE WHEN status_perbaikan='Selesai' THEN 1 ELSE 0 END) as selesai
    FROM infrastruktur"));

$total = (int)($stats['total'] ?? 0);
$berat = (int)($stats['berat'] ?? 0);
$sedang = (int)($stats['sedang'] ?? 0);
$ringan = (int)($stats['ringan'] ?? 0);
$selesai = (int)($stats['selesai'] ?? 0);

// Chart data per kecamatan
$kec_data = [];
$kec_query = mysqli_query($koneksi, "SELECT kecamatan, COUNT(*) as jumlah FROM infrastruktur GROUP BY kecamatan ORDER BY jumlah DESC LIMIT 10");
while ($row = mysqli_fetch_assoc($kec_query)) {
    $kec_data[] = [
        'label' => $row['kecamatan'],
        'data' => (int)$row['jumlah']
    ];
}

// Chart data per tahun
$tahun_data = [];
$tahun_query = mysqli_query($koneksi, "SELECT tahun_anggaran, COUNT(*) as jumlah FROM infrastruktur GROUP BY tahun_anggaran ORDER BY tahun_anggaran DESC LIMIT 10");
while ($row = mysqli_fetch_assoc($tahun_query)) {
    $tahun_data[] = [
        'label' => $row['tahun_anggaran'],
        'data' => (int)$row['jumlah']
    ];
}

// Status pie
$status_data = [];
$status_query = mysqli_query($koneksi, "SELECT status_perbaikan, COUNT(*) as jumlah FROM infrastruktur GROUP BY status_perbaikan");
while ($row = mysqli_fetch_assoc($status_query)) {
    $status_data[] = [
        'label' => $row['status_perbaikan'],
        'data' => (int)$row['jumlah']
    ];
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Monitoring Infrastruktur</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <!-- Stat Cards -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $total ?></h3>
                        <p>Total Data</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= $berat ?></h3>
                        <p>Rusak Berat</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $sedang ?></h3>
                        <p>Rusak Sedang</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $selesai ?></h3>
                        <p>Selesai</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="card-title">Kerusakan per Kecamatan</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartKecamatan" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="card-title">Status Perbaikan</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartStatus" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="card-title">Per Tahun</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="chartTahun" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const kecCtx = document.getElementById('chartKecamatan').getContext('2d');
new Chart(kecCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($kec_data, 'label')) ?>,
        datasets: [{
            label: 'Jumlah',
            data: <?= json_encode(array_column($kec_data, 'data')) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.8)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});

const statusCtx = document.getElementById('chartStatus').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($status_data, 'label')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($status_data, 'data')) ?>,
            backgroundColor: ['#dc3545', '#ffc107', '#28a745']
        }]
    },
    options: { responsive: true }
});

const tahunCtx = document.getElementById('chartTahun').getContext('2d');
new Chart(tahunCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($tahun_data, 'label')) ?>,
        datasets: [{
            label: 'Jumlah Kasus',
            data: <?= json_encode(array_column($tahun_data, 'data')) ?>,
            borderColor: 'rgba(40, 167, 69, 1)',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<?php include 'footer.php'; ?>

