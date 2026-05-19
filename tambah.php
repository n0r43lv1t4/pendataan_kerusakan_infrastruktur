<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['level'] == 'Pimpinan') {
    header("Location: data_infrastruktur.php");
    exit;
}

$error = '';
$success = '';

// Get kategori from URL parameter
$kategori_default = isset($_GET['kategori']) ? $_GET['kategori'] : '';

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
    $tahun = $_POST['tahun_anggaran'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $foto = NULL;
    
// Data Pemilik Rumah
    $no_kk = !empty($_POST['no_kk']) ? mysqli_real_escape_string($koneksi, $_POST['no_kk']) : NULL;
    $nama_kepala_keluarga = !empty($_POST['nama_kepala_keluarga']) ? mysqli_real_escape_string($koneksi, $_POST['nama_kepala_keluarga']) : NULL;
    $no_hp = !empty($_POST['no_hp']) ? mysqli_real_escape_string($koneksi, $_POST['no_hp']) : NULL;
    $nik = !empty($_POST['nik']) ? mysqli_real_escape_string($koneksi, $_POST['nik']) : NULL;
    $jumlah_anggota_keluarga = !empty($_POST['jumlah_anggota_keluarga']) ? (int)$_POST['jumlah_anggota_keluarga'] : NULL;
    $status_kepemilikan = !empty($_POST['status_kepemilikan']) ? mysqli_real_escape_string($koneksi, $_POST['status_kepemilikan']) : NULL;
    $alamat_lengkap = !empty($_POST['alamat_lengkap']) ? mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']) : NULL;

    // Upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($foto_ext, ['jpg', 'jpeg', 'png'])) {
            $foto = 'INFRA_' . date('YmdHis') . '_' . rand(1000,9999) . '.' . $foto_ext;
            $upload_dir = 'assets/img/';
            if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto)) {
                // Upload success
            } else {
                $error = "Gagal upload foto!";
            }
        } else {
            $error = "Format foto tidak didukung! Gunakan JPG/PNG";
        }
    }

if (!$error) {
        $query = "INSERT INTO infrastruktur (tanggal, nama_infrastruktur, jenis_infrastruktur, lokasi, desa, kecamatan, latitude, longitude, tingkat_kerusakan, status_perbaikan, tahun_anggaran, foto, keterangan, no_kk, nama_kepala_keluarga, no_hp, nik, jumlah_anggota_keluarga, status_kepemilikan, alamat_lengkap, created_by) VALUES (CURDATE(), '$nama', '$jenis', '$lokasi', '$desa', '$kecamatan', " . ($latitude ? "'$latitude'" : "NULL") . ", " . ($longitude ? "'$longitude'" : "NULL") . ", '$tingkat', '$status', $tahun, " . ($foto ? "'$foto'" : "NULL") . ", '$keterangan', " . ($no_kk ? "'$no_kk'" : "NULL") . ", " . ($nama_kepala_keluarga ? "'$nama_kepala_keluarga'" : "NULL") . ", " . ($no_hp ? "'$no_hp'" : "NULL") . ", " . ($nik ? "'$nik'" : "NULL") . ", " . ($jumlah_anggota_keluarga !== NULL ? $jumlah_anggota_keluarga : "NULL") . ", " . ($status_kepemilikan ? "'$status_kepemilikan'" : "NULL") . ", " . ($alamat_lengkap ? "'$alamat_lengkap'" : "NULL") . ", {$_SESSION['id_user']})";
        
        if (mysqli_query($koneksi, $query)) {
            $success = "Data berhasil disimpan!";
            $_POST = array(); // Clear form
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

$page_title = 'Tambah Data Infrastruktur';
include 'header.php';
include 'sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Data Kerusakan Infrastruktur</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="data_infrastruktur.php">Data</a></li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= htmlspecialchars($success) ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                <?php endif; ?>

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus-circle"></i> Input Data Kerusakan
                        </h3>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Kejadian <span class="text-danger">*</span></label>
                                        <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tahun Anggaran <span class="text-danger">*</span></label>
                                        <input type="number" name="tahun_anggaran" class="form-control" min="2020" max="2030" required value="<?= date('Y') ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Infrastruktur <span class="text-danger">*</span></label>
                                <input type="text" name="nama_infrastruktur" class="form-control" placeholder="Contoh: Jalan Lintas Pidie KM 15" required maxlength="200">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jenis Infrastruktur <span class="text-danger">*</span></label>
<select name="jenis_infrastruktur" class="form-control" required>
                                            <option value="">Pilih Jenis</option>
                                            <option value="Rumah" <?= $kategori_default == 'Rumah' ? 'selected' : '' ?>>Rumah</option>
                                            <option value="Sekolah" <?= $kategori_default == 'Sekolah' ? 'selected' : '' ?>>Sekolah</option>
                                            <option value="Rumah sakit" <?= $kategori_default == 'Rumah sakit' ? 'selected' : '' ?>>Rumah Sakit</option>
                                            <option value="Kantor" <?= $kategori_default == 'Kantor' ? 'selected' : '' ?>>Kantor</option>
                                            <option value="Tempat ibadah" <?= $kategori_default == 'Tempat ibadah' ? 'selected' : '' ?>>Tempat Ibadah</option>
                                            <option value="Jalan" <?= $kategori_default == 'Jalan' ? 'selected' : '' ?>>Jalan</option>
                                            <option value="Jembatan" <?= $kategori_default == 'Jembatan' ? 'selected' : '' ?>>Jembatan</option>
                                            <option value="Fasilitas umum" <?= $kategori_default == 'Fasilitas umum' ? 'selected' : '' ?>>Fasilitas Umum</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tingkat Kerusakan <span class="text-danger">*</span></label>
                                        <select name="tingkat_kerusakan" class="form-control" required>
                                            <option value="">Pilih Tingkat</option>
                                            <option value="Ringan">Ringan</option>
                                            <option value="Sedang">Sedang</option>
                                            <option value="Berat">Berat</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Kecamatan <span class="text-danger">*</span></label>
                                        <select name="kecamatan" class="form-control" required>
                                            <option value="">Pilih Kecamatan</option>
                                            <?php
                                            $kec = mysqli_query($koneksi, "SELECT nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan");
                                            while ($r = mysqli_fetch_assoc($kec)):
                                            ?>
                                            <option value="<?= $r['nama_kecamatan'] ?>"><?= $r['nama_kecamatan'] ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Desa <span class="text-danger">*</span></label>
                                        <input type="text" name="desa" class="form-control" placeholder="Nama Desa/Gampong" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Lokasi Detail <span class="text-danger">*</span></label>
                                <textarea name="lokasi" class="form-control" rows="2" placeholder="Contoh: Jln Lintas Pidie KM 15+200, simpang Empat" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Latitude</label>
                                        <input type="text" name="latitude" class="form-control" placeholder="5.152345">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Longitude</label>
                                        <input type="text" name="longitude" class="form-control" placeholder="96.253456">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Foto Kerusakan</label>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                        <small class="form-text text-muted">JPG, PNG max 5MB</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status Perbaikan <span class="text-danger">*</span></label>
                                        <select name="status_perbaikan" class="form-control" required>
                                            <option value="Rusak">Rusak</option>
                                            <option value="Dalam perbaikan">Dalam Perbaikan</option>
                                            <option value="Selesai">Selesai</option>
                                        </select>
                                    </div>
                                </div>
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
                                                <input type="text" name="no_kk" class="form-control" placeholder="Contoh: 1101010101010001" maxlength="20">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nama Kepala Keluarga</label>
                                                <input type="text" name="nama_kepala_keluarga" class="form-control" placeholder="Nama Kepala Keluarga" maxlength="100">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Jumlah Anggota Keluarga</label>
                                                <input type="number" name="jumlah_anggota_keluarga" class="form-control" placeholder="Contoh: 4" min="1">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Status Kepemilikan</label>
                                                <select name="status_kepemilikan" class="form-control">
                                                    <option value="">Pilih Status</option>
                                                    <option value="Milik sendiri">Milik sendiri</option>
                                                    <option value="Sewa">Sewa</option>
                                                    <option value="Kontrak">Kontrak</option>
                                                    <option value="Lainnya">Lainnya</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>NIK</label>
                                                <input type="text" name="nik" class="form-control" placeholder="Contoh: 1101010101010001" maxlength="20">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>No. HP</label>
                                                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" maxlength="20">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Alamat Lengkap</label>
                                                <textarea name="alamat_lengkap" class="form-control" rows="2" placeholder="Alamat lengkap rumah (JL. Raya/No. Rumah, dsb)"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Detail kerusakan, penyebab bencana (gempa, banjir, longsor, tsunami)"></textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                            <a href="data_infrastruktur.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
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
    $('select[name="jenis_infrastruktur"]').on('change', function() {
        if ($(this).val() === 'Rumah') {
            $('#dataPemilikRumah').slideDown();
        } else {
            $('#dataPemilikRumah').slideUp();
        }
    }).trigger('change');
});
</script>

