<?php
session_start();
if (isset($_SESSION['username'])) {
    $level = $_SESSION['level'];
    if ($level == 'Admin') {
        header("Location: admin/dashboard.php");
    } elseif ($level == 'Petugas') {
        header("Location: petugas/dashboard.php");
    } else {
        header("Location: pimpinan/dashboard.php");
    }
    exit;
} else {
    header("Location: login.php");
}
exit;
?>

