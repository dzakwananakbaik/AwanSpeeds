<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Ambil nama foto dulu untuk dihapus dari folder
    $q = mysqli_query($conn, "SELECT foto_p FROM produk WHERE id_p='$id'");
    $data = mysqli_fetch_assoc($q);
    $foto = $data['foto_p'];

    // Hapus file gambar jika ada
    if (file_exists($foto)) {
        unlink($foto);
    }

    // Hapus dari database
    mysqli_query($conn, "DELETE FROM produk WHERE id_p='$id'");

    echo "<script>alert('Produk berhasil dihapus!'); window.location='admin_produk.php';</script>";
}
?>