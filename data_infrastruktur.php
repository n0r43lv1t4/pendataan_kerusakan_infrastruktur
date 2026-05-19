<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get category from URL parameter with default value 'semua'
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';

// Set category title and filter based on category
switch ($kategori) {
    case 'rumah':
        $category_title = 'Rumah';
        $category_filter = " AND i.jenis_infrastruktur = 'Rumah'";
        break;
    case 'gedung':
        $category_title = 'Gedung';
        $category_filter = " AND i.jenis_infrastruktur = 'Gedung'";
        break;
    case 'jalan':
        $category_title = 'Jalan';
        $category_filter = " AND i.jenis_infrastruktur = 'Jalan'";
        break;
    case 'jembatan':
        $category_title = 'Jembatan';
        $category_filter = " AND i.jenis_infrastruktur = 'Jembatan'";
        break;
    case 'fasilitas':
        $category_title = 'Fasilitas Umum';
        $category_filter = " AND i.jenis_infrastruktur = 'Fasilitas Umum'";
        break;
    default:
        $category_title = 'Semua';
        $category_filter = "";
}

$page_title = 'Data Kerusakan Infrastruktur';

include 'header.php';
include 'sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Kerusakan Infrastruktur</h1>
                </div>
                <div class="col-sm-6">
                    <div class="float-right">
                        <a href="tambah.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Tabs -->
    <section class="content-header pb-0">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="nav nav-tabs card-header-tabs">
                        <div class="nav-item">
                            <a href="data_infrastruktur.php?kategori=semua" class="nav-link <?= $kategori == 'semua' ? 'active' : '' ?>">
                                <i class="fas fa-list"></i> Semua
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="data_infrastruktur.php?kategori=rumah" class="nav-link <?= $kategori == 'rumah' ? 'active' : '' ?>">
                                <i class="fas fa-home"></i> Rumah
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="data_infrastruktur.php?kategori=gedung" class="nav-link <?= $kategori == 'gedung' ? 'active' : '' ?>">
                                <i class="fas fa-building"></i> Gedung
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="data_infrastruktur.php?kategori=jalan" class="nav-link <?= $kategori == 'jalan' ? 'active' : '' ?>">
                                <i class="fas fa-road"></i> Jalan
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="data_infrastruktur.php?kategori=jembatan" class="nav-link <?= $kategori == 'jembatan' ? 'active' : '' ?>">
                                <i class="fas fa-archway"></i> Jembatan
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="data_infrastruktur.php?kategori=fasilitas" class="nav-link <?= $kategori == 'fasilitas' ? 'active' : '' ?>">
                                <i class="fas fa-landmark"></i> Fasilitas Umum
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Data Kerusakan: <?= $category_title ?></h3>
                    </div>
                    <div class="card-body">
                        <table id="dataTable" class="table table-bordered table-striped">
<thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <?php if ($kategori == 'rumah'): ?>
                                    <th>No. KK</th>
                                    <th>Nama Kepala Keluarga</th>
                                    <th>No. HP</th>
                                    <?php endif; ?>
                                    <th>Nama Infrastruktur</th>
                                    <?php if ($kategori == 'rumah'): ?>
                                    <th>Alamat Lengkap</th>
                                    <?php endif; ?>
                                    <th>Jenis</th>
                                    <th>Desa</th>
                                    <th>Kecamatan</th>
                                    <th>Tingkat</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT i.*, k.nama_kecamatan 
                                        FROM infrastruktur i 
                                        LEFT JOIN kecamatan k ON i.kecamatan = k.nama_kecamatan 
                                        WHERE 1=1 $category_filter
                                        ORDER BY i.id DESC";
                                $result = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)):
                                ?>
<tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <?php if ($kategori == 'rumah'): ?>
                                    <td><?= htmlspecialchars($row['no_kk'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_kepala_keluarga'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['no_hp'] ?? '-') ?></td>
                                    <?php endif; ?>
                                    <td><?= htmlspecialchars($row['nama_infrastruktur']) ?></td>
                                    <?php if ($kategori == 'rumah'): ?>
                                    <td><?= htmlspecialchars($row['alamat_lengkap'] ?? '-') ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <span class="badge badge-info"><?= $row['jenis_infrastruktur'] ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($row['desa']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_kecamatan'] ?: $row['kecamatan']) ?></td>
                                    <td>
                                        <?php $tingkat = $row['tingkat_kerusakan']; ?>
                                        <span class="badge badge-<?= $tingkat == 'Berat' ? 'danger' : ($tingkat == 'Sedang' ? 'warning' : 'success') ?>">
                                            <?= $tingkat ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $status = $row['status_perbaikan']; ?>
                                        <span class="badge badge-<?= $status == 'Selesai' ? 'success' : ($status == 'Dalam perbaikan' ? 'warning' : 'secondary') ?>">
                                            <?= $status ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['foto']): ?>
                                            <img src="assets/img/<?= htmlspecialchars($row['foto']) ?>" width="60" height="40" class="img-thumbnail" onclick="window.open(this.src)">
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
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
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>

<script>
$(function () {
    $('#dataTable').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "pageLength": 25,
        "order": [[ 1, "desc" ]],
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
        "language": {
            "emptyTable": "Tidak ada data kerusakan infrastruktur",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data"
        }
    }).buttons().container().appendTo('#dataTable_wrapper .col-md-6:eq(0)');
});
</script>

