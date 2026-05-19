<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: data_infrastruktur.php");
    exit;
}

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT i.*, u.nama_lengkap FROM infrastruktur i LEFT JOIN `user` u ON i.created_by = u.id_user WHERE i.id = $id"));

if (!$data) {
    header("Location: data_infrastruktur.php");
    exit;
}

$page_title = 'Detail ' . $data['nama_infrastruktur'];
include 'header.php';
include 'sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Infrastruktur</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><?= htmlspecialchars($data['nama_infrastruktur']) ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Tanggal</th>
                                        <td><?= date('d/m/Y', strtotime($data['tanggal'])) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jenis</th>
                                        <td><span class="badge badge-info"><?= $data['jenis_infrastruktur'] ?></span></td>
                                    </tr>
                                    <tr>
                                        <th>Kecamatan</th>
                                        <td><?= htmlspecialchars($data['kecamatan']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Desa</th>
                                        <td><?= htmlspecialchars($data['desa']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tingkat Kerusakan</th>
                                        <td>
                                            <?php $tingkat = $data['tingkat_kerusakan']; ?>
                                            <span class="badge badge-<?= $tingkat == 'Berat' ? 'danger' : ($tingkat == 'Sedang' ? 'warning' : 'success') ?>"><?= $tingkat ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <?php $status = $data['status_perbaikan']; ?>
                                            <span class="badge badge-<?= $status == 'Selesai' ? 'success' : ($status == 'Dalam perbaikan' ? 'warning' : 'secondary') ?>"><?= $status ?></span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Lokasi</th>
                                        <td><?= nl2br(htmlspecialchars($data['lokasi'])) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Anggaran</th>
                                        <td><?= $data['tahun_anggaran'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Koordinat</th>
                                        <td><?= htmlspecialchars($data['latitude'] ?? '-') ?>, <?= htmlspecialchars($data['longitude'] ?? '-') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat oleh</th>
                                        <td><?= htmlspecialchars($data['nama_lengkap'] ?? 'Tidak diketahui') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Dibuat</th>
                                        <td><?= date('d/m/Y H:i', strtotime($data['created_at'])) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

<?php if ($data['jenis_infrastruktur'] == 'Rumah' && ($data['no_kk'] ?? '' || $data['nama_kepala_keluarga'] ?? '' || $data['no_hp'] ?? '' || $data['alamat_lengkap'] ?? '')): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Data Pemilik Rumah</h5>
                                <table class="table table-borderless">
                                    <?php if ($data['no_kk']): ?>
                                    <tr>
                                        <th>No. KK</th>
                                        <td><?= htmlspecialchars($data['no_kk']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if ($data['nama_kepala_keluarga']): ?>
                                    <tr>
                                        <th>Nama Kepala Keluarga</th>
                                        <td><?= htmlspecialchars($data['nama_kepala_keluarga']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if ($data['no_hp']): ?>
                                    <tr>
                                        <th>No. HP</th>
                                        <td><?= htmlspecialchars($data['no_hp']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if ($data['alamat_lengkap']): ?>
                                    <tr>
                                        <th>Alamat Lengkap</th>
                                        <td><?= nl2br(htmlspecialchars($data['alamat_lengkap'])) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($data['keterangan']): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Keterangan</h5>
                                <div class="border-left border-primary pl-3 p-3">
                                    <?= nl2br(htmlspecialchars($data['keterangan'])) ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($data['foto']): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Foto Kerusakan</h5>
                                <div class="gallery">
                                    <a href="assets/img/<?= htmlspecialchars($data['foto']) ?>" class="img-zoom">
                                        <img src="assets/img/<?= htmlspecialchars($data['foto']) ?>" class="img-fluid shadow" style="max-height: 500px; width: 100%; object-fit: cover;">
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <?php if ($_SESSION['level'] == 'Admin'): ?>
                        <a href="edit.php?id=<?= $data['id'] ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Data
                        </a>
                        <a href="hapus.php?id=<?= $data['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                        <?php endif; ?>
                        <a href="data_infrastruktur.php" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Kembali ke List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.img-zoom {
    position: relative;
    display: inline-block;
    overflow: hidden;
}
.img-zoom img {
    transition: transform 0.3s;
}
.img-zoom:hover img {
    transform: scale(1.05);
}
</style>

<?php include 'footer.php'; ?>

