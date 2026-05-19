<?php
session_start();
include 'config/koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $query = "SELECT * FROM `user` WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['level'] = $user['level'];

        // Redirect based on level
        if ($_SESSION['level'] == 'Admin') {
            header("Location: admin/dashboard.php");
        } elseif ($_SESSION['level'] == 'Petugas') {
            header("Location: petugas/dashboard.php");
        } else {
            header("Location: pimpinan/dashboard.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SISTEM PENDATAAN KERUSAKAN INFRASTRUKTUR PIDIE</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #0056b3 0%, #007bff 100%); 
            min-height: 100vh; 
        }
        .login-box { width: 400px; margin: 7% auto; }
        .login-logo a { color: #fff; font-size: 1.8rem; font-weight: 300; text-decoration: none; }
        .login-logo span { font-size: 0.9rem; opacity: 0.9; }
        .card { box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .main-footer { 
            background: linear-gradient(135deg, #0056b3 0%, #007bff 100%); 
            color: white; 
            padding: 10px 0; 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0; 
        }
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="#">
            <b>SISTEM PENDATAAN</b><br>
            <span>INFRASTRUKTUR PIDIE</span>
        </a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk ke Sistem</p>
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <form method="post">
                <div class="input-group mb-4">
                    <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-4">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<footer class="main-footer text-center">
    <strong>&copy; 2026 NORA ELVITA</strong> - Sistem Pendataan Kerusakan Infrastruktur Pasca Bencana
</footer>
</body>
</html>

