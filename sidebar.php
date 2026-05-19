<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url() ?>" class="brand-link">
        <span class="brand-text font-weight-light">
            <i class="fas fa-road mr-2"></i>SI PIDIE INFRA
        </span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent nav-compact" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
<a href="<?= base_url( $_SESSION['level'] == 'Admin' ? 'admin/dashboard.php' : ($_SESSION['level'] == 'Petugas' ? 'petugas/dashboard.php' : 'pimpinan/dashboard.php') ) ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' || basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">

                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                
<?php if ($_SESSION['level'] != 'Pimpinan'): ?>
                <li class="nav-header">KATEGORI INFRASTRUKTUR</li>
                <li class="nav-item">
                    <a href="<?= base_url('data_rumah.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_rumah.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Kerusakan Rumah</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('data_gedung.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_gedung.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Kerusakan Gedung</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('data_jalan.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_jalan.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-road"></i>
                        <p>Kerusakan Jalan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('data_jembatan.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_jembatan.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-archway"></i>
                        <p>Kerusakan Jembatan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('data_fasilitas_umum.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_fasilitas_umum.php' ? 'active' : '' ?>">
<i class="nav-icon fas fa-landmark"></i>
                        <p>Kerusakan Fasilitas Umum</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('data_infrastruktur.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_infrastruktur.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Semua Data</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('tambah.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'tambah.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-plus-circle"></i>
                        <p>Tambah Data</p>
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a href="<?= base_url('monitoring.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'monitoring.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Monitoring</p>

                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('laporan.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-pdf"></i>
                        <p>Laporan</p>

                    </a>
                </li>
                
                <?php if ($_SESSION['level'] == 'Admin'): ?>
                <li class="nav-header">ADMIN PANEL</li>
                <li class="nav-item">
                    <a href="<?= base_url('data_infrastruktur.php') ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'data_infrastruktur.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Kelola Data</p>

                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('edit.php') ?>" class="nav-link">
                        <i class="nav-icon fas fa-edit"></i>
                        <p>Edit Data</p>

                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('hapus.php') ?>" class="nav-link">
                        <i class="nav-icon fas fa-trash"></i>
                        <p>Hapus Data</p>

                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item mt-auto">
                    <a href="<?= base_url('logout.php') ?>" class="nav-link text-danger">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>

                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

