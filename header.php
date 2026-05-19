<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' | ' : '' ?>SISTEM PENDATAAN KERUSAKAN INFRASTRUKTUR PIDIE</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        :root {
            --pidie-blue: #0056b3;
            --pidie-dark: #003d82;
            --pidie-light: #e3f2fd;
        }
        body { font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, sans-serif; }
        .navbar { background: linear-gradient(135deg, var(--pidie-blue), var(--pidie-dark)) !important; }
        .main-sidebar { background: var(--pidie-dark); }
        .brand-link .brand-text { color: white; font-weight: bold; font-size: 1.2rem; }
        .content-header h1 { color: var(--pidie-blue); font-weight: 600; }
        .small-box { transition: transform 0.3s; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .small-box:hover { transform: translateY(-5px); }
        .card-primary.card-outline { border-top: 3px solid var(--pidie-blue); }
        .badge { font-size: 0.8em; }
        .main-footer { background: var(--pidie-blue); color: white; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user"></i>
                    <span><?= $_SESSION['nama_lengkap'] ?> (<?= ucfirst($_SESSION['level']) ?>)</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0">
                    <ul class="menu">
                        <li class="user-header bg-primary">
                            <img src="assets/img/avatar5.png" class="img-circle elevation-2" alt="User Image">
                            <p>
                                <?= $_SESSION['nama_lengkap'] ?> - <?= ucfirst($_SESSION['level']) ?>
                                <small>Member since <?= date('M. Y', strtotime($_SESSION['created_at'] ?? 'now')) ?></small>
                            </p>
                        </li>
                        <li class="user-footer">
                            <a href="logout.php" class="btn btn-default btn-flat text-danger float-right">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </nav>

