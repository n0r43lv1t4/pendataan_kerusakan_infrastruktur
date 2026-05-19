<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$page_title = 'Laporan Kerusakan Infrastruktur';
include 'header.php';
include 'sidebar.php';

// Filter
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$kecamatan = isset($_GET['kecamatan']) ? $_GET['kecamatan'] : '';
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Build query
$where = "WHERE 1=1";
$params = [];
if ($tahun != '') {
    $where .= " AND tahun_anggaran = ?";
    $params[] = $tahun;
}
if ($kecamatan != '') {
    $where .= " AND kecamatan = ?";
    $params[] = $kecamatan;
}
if ($jenis != '') {
    $where .= " AND jenis_infrastruktur = ?";
    $params[] = $jenis;
}
if ($status != '') {
    $where .= " AND status_perbaikan = ?";
    $params[] = $status;
}

$filter_query = "SELECT i.*, k.nama_kecamatan FROM infrastruktur i LEFT JOIN kecamatan k ON i.kecamatan = k.nama_kecamatan $where ORDER BY tanggal DESC";

$stmt = $koneksi->prepare($filter_query);
if (!empty($params)) {
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Laporan Kerusakan Infrastruktur</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Filter Laporan</h3>
                    </div>
                    <div class="card-body">
                        <form method="GET">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tahun</label>
                                        <select name="tahun" class="form-control">
                                            <option value="">Semua Tahun</option>
                                            <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Kecamatan</label>
                                        <select name="kecamatan" class="form-control">
                                            <option value="">Semua Kecamatan</option>
                                            <?php
                                            $kec_query = mysqli_query($koneksi, "SELECT DISTINCT kecamatan FROM infrastruktur ORDER BY kecamatan");
                                            while ($k = mysqli_fetch_assoc($kec_query)):
                                            ?>
                                            <option value="<?= htmlspecialchars($k['kecamatan']) ?>" <?= $kecamatan == $k['kecamatan'] ? 'selected' : '' ?>><?= htmlspecialchars($k['kecamatan']) ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Jenis</label>
                                        <select name="jenis" class="form-control">
                                            <option value="">Semua Jenis</option>
                                            <option value="Jalan" <?= $jenis == 'Jalan' ? 'selected' : '' ?>>Jalan</option>
                                            <option value="Jembatan" <?= $jenis == 'Jembatan' ? 'selected' : '' ?>>Jembatan</option>
                                            <option value="Sekolah" <?= $jenis == 'Sekolah' ? 'selected' : '' ?>>Sekolah</option>
                                            <option value="Rumah" <?= $jenis == 'Rumah' ? 'selected' : '' ?>>Rumah</option>
                                            <option value="Rumah sakit" <?= $jenis == 'Rumah sakit' ? 'selected' : '' ?>>Rumah Sakit</option>
                                            <option value="Kantor" <?= $jenis == 'Kantor' ? 'selected' : '' ?>>Kantor</option>
                                            <option value="Tempat ibadah" <?= $jenis == 'Tempat ibadah' ? 'selected' : '' ?>>Tempat Ibadah</option>
                                            <option value="Fasilitas umum" <?= $jenis == 'Fasilitas umum' ? 'selected' : '' ?>>Fasilitas Umum</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="">Semua Status</option>
                                            <option value="Rusak" <?= $status == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                                            <option value="Dalam perbaikan" <?= $status == 'Dalam perbaikan' ? 'selected' : '' ?>>Dalam Perbaikan</option>
                                            <option value="Selesai" <?= $status == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-filter"></i> Filter
                                            </button>
                                            <a href="laporan.php" class="btn btn-secondary">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Hasil Laporan (<?= mysqli_num_rows($result) ?> data)</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <?php if ($jenis === 'Rumah'): ?>
                                <table id="laporanTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>No. KK</th>
                                            <th>Nama Kepala Keluarga</th>
                                            <th>No. HP</th>
                                            <th>Nama Infrastruktur</th>
                                            <th>Alamat Lengkap</th>
                                            <th>Kecamatan</th>
                                            <th>Desa</th>
                                            <th>Tingkat</th>
                                            <th>Status</th>
                                            <th>Foto</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        mysqli_data_seek($result, 0);
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)): 
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                            <td><?= htmlspecialchars($row['no_kk'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['nama_kepala_keluarga'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['no_hp'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['nama_infrastruktur']) ?></td>
                                            <td><?= htmlspecialchars($row['alamat_lengkap'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['nama_kecamatan'] ?: htmlspecialchars($row['kecamatan'])) ?></td>
                                            <td><?= htmlspecialchars($row['desa'] ?? '-') ?></td>
                                            <td>
                                                <?php $tingkat = $row['tingkat_kerusakan']; ?>
                                                <span class="badge badge-<?= $tingkat == 'Berat' ? 'danger' : ($tingkat == 'Sedang' ? 'warning' : 'success') ?>">
                                                    <?= $tingkat ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php $statusBadge = $row['status_perbaikan']; ?>
                                                <span class="badge badge-<?= $statusBadge == 'Selesai' ? 'success' : ($statusBadge == 'Dalam perbaikan' ? 'warning' : 'secondary') ?>">
                                                    <?= $statusBadge ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (!empty($row['foto'])): ?>
                                                    <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" width="60" height="40" class="img-thumbnail" onclick="window.open(this.src)">
                                                <?php else: ?>
                                                    <span class="text-muted">Tidak ada foto</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info" title="Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if ($_SESSION['level'] == 'Admin'): ?>
                                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus data ini?')" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <table id="laporanTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama</th>
                                            <th>Jenis</th>
                                            <th>Kecamatan</th>
                                            <th>Tingkat</th>
                                            <th>Status</th>
                                            <th>Foto</th>
                                            <th>Tahun</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        mysqli_data_seek($result, 0);
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)): 
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                            <td><?= htmlspecialchars($row['nama_infrastruktur']) ?></td>
                                            <td><?= $row['jenis_infrastruktur'] ?></td>
                                            <td><?= htmlspecialchars($row['nama_kecamatan'] ?: htmlspecialchars($row['kecamatan'])) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $row['tingkat_kerusakan'] == 'Berat' ? 'danger' : ($row['tingkat_kerusakan'] == 'Sedang' ? 'warning' : 'success') ?>">
                                                    <?= $row['tingkat_kerusakan'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= $row['status_perbaikan'] == 'Selesai' ? 'success' : ($row['status_perbaikan'] == 'Dalam perbaikan' ? 'warning' : 'secondary') ?>">
                                                    <?= $row['status_perbaikan'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($row['foto']): ?>
                                                    <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" width="60" height="40" class="img-thumbnail" onclick="window.open(this.src)">
                                                <?php else: ?>
                                                    <span class="text-muted">Tidak ada foto</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $row['tahun_anggaran'] ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer clearfix">
                        <div class="float-left">
                            Total: <?= mysqli_num_rows($result) ?> data
                        </div>
                        <div class="float-right">
                            <button class="btn btn-success" onclick="$('#laporanTable').DataTable().button(0).trigger();">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </button>
                            <button class="btn btn-info" onclick="$('#laporanTable').DataTable().button(1).trigger();">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </button>
                            <button class="btn btn-secondary" onclick="$('#laporanTable').DataTable().button(4).trigger();">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(function () {
    $('#laporanTable').DataTable({
        "responsive": true,
        "pageLength": 25,
        "lengthChange": true,
        "order": [[ 1, "desc" ]],
        "buttons": [
            {
                extend: 'pdfHtml5',
                title: 'Laporan Kerusakan Infrastruktur Pidie - <?= $tahun ?>'
            },
            {
                extend: 'excelHtml5',
                title: 'Laporan Kerusakan Infrastruktur Pidie - <?= $tahun ?>'
            },
            'copy', 'print', 'colvis'
        ],
        "language": {
            "emptyTable": "Tidak ada data dengan filter ini",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "search": "Cari dalam laporan:"
        },
        dom: 'Bfrtip'
    });
});
</script>

<?php include 'footer.php'; ?>

