<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$page_title = 'Data Kerusakan Rumah';

include 'header.php';
include 'sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Kerusakan Rumah</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-12">
                <?php if ($_SESSION['level'] != 'Pimpinan'): ?>
                <div class="card-header pb-0">
                    <a href="tambah.php?kategori=Rumah" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Data Rumah
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <table id="dataTable" class="table table-bordered table-striped">
<thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>No. KK</th>
                                    <th>Nama Kepala Keluarga</th>
                                    <th>NIK</th>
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
                                $query = "SELECT i.*, k.nama_kecamatan 
                                        FROM infrastruktur i 
                                        LEFT JOIN kecamatan k ON i.kecamatan = k.nama_kecamatan 
                                        WHERE i.jenis_infrastruktur = 'Rumah'
                                        ORDER BY i.id DESC";
                                $result = mysqli_query($koneksi, $query);
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)):
                                ?>
<tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
<td><?= htmlspecialchars($row['no_kk'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_kepala_keluarga'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nik'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['no_hp'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_infrastruktur']) ?></td>
<td><?= htmlspecialchars($row['alamat_lengkap'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_kecamatan'] ?: $row['kecamatan']) ?></td>
                                    <td><?= htmlspecialchars($row['desa']) ?></td>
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
        "order": [[ 1, "desc"]],
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
        "language": {
            "emptyTable": "Tidak ada data kerusakan rumah",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data"
        }
    }).buttons().container().appendTo('#dataTable_wrapper .col-md-6:eq(0)');
});
</script>
