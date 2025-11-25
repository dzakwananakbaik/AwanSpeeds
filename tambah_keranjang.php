<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Terjadi kesalahan', 'new_total' => 0, 'id_keranjang' => 0];

// 1. Cek Login
if (!isset($_SESSION['username'])) {
    $response['status'] = 'login_required';
    $response['message'] = 'Silakan login terlebih dahulu!';
    echo json_encode($response);
    exit();
}

$username = $_SESSION['username'];
$id_produk = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// 2. Proses Database
if ($id_produk > 0) {
    // Cek apakah produk sudah ada di keranjang
    $cek_cart = mysqli_query($conn, "SELECT id_keranjang FROM keranjang WHERE username='$username' AND id_produk='$id_produk'");

    if (mysqli_num_rows($cek_cart) > 0) {
        // Jika sudah ada, Update QTY
        $row = mysqli_fetch_assoc($cek_cart);
        $id_keranjang_item = $row['id_keranjang']; // Ambil ID yang sudah ada

        $query = "UPDATE keranjang SET qty = qty + 1 WHERE id_keranjang='$id_keranjang_item'";
    } else {
        // Jika belum ada, Insert baru
        $query = "INSERT INTO keranjang (username, id_produk, qty) VALUES ('$username', '$id_produk', 1)";
    }

    if (mysqli_query($conn, $query)) {
        // Jika ini insert baru, ambil ID terakhir yang dibuat
        if (!isset($id_keranjang_item)) {
            $id_keranjang_item = mysqli_insert_id($conn);
        }

        // Hitung Total Keranjang untuk Badge Navbar
        $query_total = "SELECT SUM(qty) as total FROM keranjang WHERE username='$username'";
        $result_total = mysqli_query($conn, $query_total);
        $data_total = mysqli_fetch_assoc($result_total);

        $response['status'] = 'success';
        $response['message'] = 'Produk berhasil ditambahkan!';
        $response['new_total'] = $data_total['total'] ?? 0;
        $response['id_keranjang'] = $id_keranjang_item; // KEMBALIKAN ID KERANJANG
    } else {
        $response['message'] = 'Gagal menyimpan ke database.';
    }
} else {
    $response['message'] = 'ID Produk tidak valid.';
}

echo json_encode($response);
?>