<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id_keranjang = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_keranjang > 0) {
    $query = "DELETE FROM keranjang WHERE id_keranjang = $id_keranjang";
    mysqli_query($conn, $query);
}

header("Location: keranjang.php"); // Kembali ke halaman keranjang
exit();
?>