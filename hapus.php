<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'Admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Get data for foto
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM infrastruktur WHERE id = $id"));
    
    // Delete from DB
    $delete_query = "DELETE FROM infrastruktur WHERE id = $id";
    
    if (mysqli_query($koneksi, $delete_query)) {
        // Delete foto if exists
        if ($data['foto'] && file_exists('assets/img/' . $data['foto'])) {
            unlink('assets/img/' . $data['foto']);
        }
        $message = "Data berhasil dihapus!";
    } else {
        $message = "Error: " . mysqli_error($koneksi);
    }
}

header("Location: data_infrastruktur.php?msg=" . urlencode($message));
exit;
?>

