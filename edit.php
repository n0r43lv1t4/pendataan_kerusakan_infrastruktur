<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] == 'Pimpinan') {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: data_infrastruktur.php");
    exit;
}

$error = '';
$success = '';

// Get data
$query = "SELECT * FROM infrastruktur WHERE id = $id";
$data = mysqli_fetch_assoc(mysqli_query($koneksi, $query));

if (!$data) {
    header("Location: data_infrastruktur.php");
    exit;
}

if ($_POST) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_infrastruktur']);
    $jenis = $_POST['jenis_infrastruktur'];
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $desa = mysqli_real_escape_string($koneksi, $_POST['desa']);
    $kecamatan = mysqli_real_escape_string($koneksi, $_POST['kecamatan']);
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : NULL;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : NULL;
    $tingkat = $_POST['tingkat_kerusakan'];
    $status = $_POST['status_perbaikan'];
    $tahun = (int)$_POST['tahun_anggaran'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    // Data Pemilik Rumah
    $no_kk = !empty($_POST['no_kk']) ? mysqli_real_escape_string($koneksi, $_POST['no_kk']) : NULL;
    $nama_kepala_keluarga = !empty($_POST['nama_kepala_keluarga']) ? mysqli_real_escape_string($koneksi, $_POST['nama_kepala_keluarga']) : NULL;
    $no_hp = !empty($_POST['no_hp']) ? mysqli_real_escape_string($koneksi, $_POST['no_hp']) : NULL;
    $nik = !empty($_POST['nik']) ? mysqli_real_escape_string($koneksi, $_POST['nik']) : NULL;
    $jumlah_anggota_keluarga = !empty($_POST['jumlah_anggota_keluarga']) ? (int)$_POST['jumlah_anggota_keluarga'] : NULL;
    $status_kepemilikan = !empty($_POST['status_kepemilikan']) ? mysqli_real_escape_string($koneksi, $_POST['status_kepemilikan']) : NULL;
    $alamat_lengkap = !empty($_POST['alamat_lengkap']) ? mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']) : NULL;
    
    $foto_old = $data['foto'];
    $foto = $foto_old;

    // Update foto if new
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($foto_ext, ['jpg', 'jpeg', 'png'])) {
            $foto = 'INFRA_' . date('YmdHis') . '_' . rand(1000,9999) . '.' . $foto_ext;
            $upload_dir = 'assets/img/';
            if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto)) {
                if ($foto_old && file_exists($upload_dir . $foto_old)) {
                    unlink($upload_dir . $foto_old);
                }
            }
        }
    }

    $query = "UPDATE infrastruktur SET nama_infrastruktur='$nama', jenis_infrastruktur='$jenis', lokasi='$lokasi', desa='$desa', kecamatan='$kecamatan', latitude=" . ($latitude ? "'$latitude'" : "NULL") . ", longitude=" . ($longitude ? "'$longitude'" : "NULL") . ", tingkat_kerusakan='$tingkat', status_perbaikan='$status', tahun_anggaran=$tahun, foto='$foto', keterangan='$keterangan', no_kk=" . ($no_kk ? "'$no_kk'" : "NULL") . ", nama_kepala_keluarga=" . ($nama_kepala_keluarga ? "'$nama_kepala_keluarga'" : "NULL") . ", no_hp=" . ($no_hp ? "'$no_hp'" : "NULL") . ", nik=" . ($nik ? "'$nik'" : "NULL") . ", jumlah_anggota_keluarga=" . ($jumlah_anggota_keluarga !== NULL ? $jumlah_anggota_keluarga : "NULL") . ", status_kepemilikan=" . ($status_kepemilikan ? "'$status_kepemilikan'" : "NULL") . ", alamat_lengkap=" . ($alamat_lengkap ? "'$alamat_lengkap'" : "NULL") . " WHERE id=$id";
    
    if (mysqli_query($koneksi, $query)) {
        $success = "Data berhasil diupdate!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

$page_title = 'Edit Data Infrastruktur';
include 'header.php';
include 'sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Data Infrastruktur</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Update Data <?= htmlspecialchars($data['nama_infrastruktur']) ?></h3>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tahun Anggaran</label>
                                        <input type="number" name="tahun_anggaran" class="form-control" min="2020" max="2030" value="<?= $data['tahun_anggaran'] ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Infrastruktur <span class="text-danger">*</span></label>
                                <input type="text" name="nama_infrastruktur" class="form-control" value="<?= htmlspecialchars($data['nama_infrastruktur']) ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jenis Infrastruktur <span class="text-danger">*</span></label>
                                        <select name="jenis_infrastruktur" class="form-control" required>
                                            <?php
                                            $jenis_options = ['Jalan','Jembatan','Sekolah','Rumah','Rumah sakit','Kantor','Tempat ibadah','Fasilitas umum'];
                                            foreach ($jenis_options as $opt):
                                            ?>
                                            <option value="<?= $opt ?>" <?= $data['jenis_infrastruktur'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tingkat Kerusakan <span class="text-danger">*</span></label>
                                        <select name="tingkat_kerusakan" class="form-control" required>
                                            <?php
                                            $tingkat_options = ['Ringan','Sedang','Berat'];
                                            foreach ($tingkat_options as $opt):
                                            ?>
                                            <option value="<?= $opt ?>" <?= $data['tingkat_kerusakan'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Similar form fields as tambah.php with values populated -->
                            <div class="form-group">
                                <label>Lokasi Detail <span class="text-danger">*</span></label>
                                <textarea name="lokasi" class="form-control" rows="2" required><?= htmlspecialchars($data['lokasi']) ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Kecamatan <span class="text-danger">*</span></label>
                                        <select name="kecamatan" class="form-control" required>
                                            <?php
                                            $kec_query = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan");
                                            while ($k = mysqli_fetch_assoc($kec_query)):
                                            ?>
                                            <option value="<?= $k['nama_kecamatan'] ?>" <?= $data['kecamatan'] == $k['nama_kecamatan'] ? 'selected' : '' ?>><?= $k['nama_kecamatan'] ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Desa <span class="text-danger">*</span></label>
                                        <input type="text" name="desa" class="form-control" value="<?= htmlspecialchars($data['desa']) ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Latitude</label>
                                        <input type="text" name="latitude" class="form-control" value="<?= htmlspecialchars($data['latitude'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Longitude</label>
                                        <input type="text" name="longitude" class="form-control" value="<?= htmlspecialchars($data['longitude'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Foto Saat Ini</label>
                                        <?php if ($data['foto']): ?>
                                        <img src="assets/img/<?= htmlspecialchars($data['foto']) ?>" width="200" class="img-thumbnail mb-2">
                                        <br>
                                        <small>Gambar akan diganti jika upload baru</small>
                                        <?php else: ?>
                                        <span class="text-muted">Tidak ada foto</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Foto Baru (Optional)</label>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Status Perbaikan <span class="text-danger">*</span></label>
                                <select name="status_perbaikan" class="form-control" required>
                                    <option value="Rusak" <?= $data['status_perbaikan'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                                    <option value="Dalam perbaikan" <?= $data['status_perbaikan'] == 'Dalam perbaikan' ? 'selected' : '' ?>>Dalam Perbaikan</option>
                                    <option value="Selesai" <?= $data['status_perbaikan'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                </select>
                            </div>

<!-- Data Pemilik Rumah (hanya untuk jenis_infrastruktur = 'Rumah') -->
                            <div id="dataPemilikRumah" class="card card-info mt-3" style="display: none;">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-home"></i> Data Pemilik Rumah
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>No. KK</label>
                                                <input type="text" name="no_kk" class="form-control" placeholder="Contoh: 1101010101010001" maxlength="20" value="<?= htmlspecialchars($data['no_kk'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nama Kepala Keluarga</label>
                                                <input type="text" name="nama_kepala_keluarga" class="form-control" placeholder="Nama Kepala Keluarga" maxlength="100" value="<?= htmlspecialchars($data['nama_kepala_keluarga'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>NIK</label>
                                                <input type="text" name="nik" class="form-control" placeholder="Contoh: 1101010101010001" maxlength="20" value="<?= htmlspecialchars($data['nik'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>No. HP</label>
                                                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" maxlength="20" value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Alamat Lengkap</label>
                                                <textarea name="alamat_lengkap" class="form-control" rows="2" placeholder="Alamat lengkap rumah (JL. Raya/No. Rumah, dsb)"><?= htmlspecialchars($data['alamat_lengkap'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="4"><?= htmlspecialchars($data['keterangan']) ?></textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Data
                            </button>
                            <a href="data_infrastruktur.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>

<script>
$(function() {
    // Show/hide Data Pemilik Rumah based on Jenis Infrastruktur
    function toggleDataPemilikRumah() {
        if ($('select[name="jenis_infrastruktur"]').val() === 'Rumah') {
            $('#dataPemilikRumah').slideDown();
        } else {
            $('#dataPemilikRumah').slideUp();
        }
    }
    
    // Run on load
    toggleDataPemilikRumah();
    
    // Run on change
    $('select[name="jenis_infrastruktur"]').on('change', toggleDataPemilikRumah);
});
</script>

