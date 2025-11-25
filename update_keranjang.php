<?php
session_start();
include 'db.php';

// Set header JSON
header('Content-Type: application/json');

if (!isset($_SESSION['username']) || !isset($_POST['id']) || !isset($_POST['action'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$id_keranjang = (int) $_POST['id'];
$action = $_POST['action'];

// 1. Cek QTY saat ini
$query = mysqli_query($conn, "SELECT qty FROM keranjang WHERE id_keranjang = $id_keranjang");
$row = mysqli_fetch_assoc($query);
$current_qty = (int) $row['qty'];

// 2. Hitung QTY baru
if ($action === 'increase') {
    $new_qty = $current_qty + 1;
} else {
    $new_qty = $current_qty - 1;
}

// 3. Validasi (Tidak boleh kurang dari 1)
if ($new_qty < 1) {
    echo json_encode(['status' => 'error', 'message' => 'Minimal 1 barang']);
    exit;
}

// 4. Update Database
$update = mysqli_query($conn, "UPDATE keranjang SET qty = $new_qty WHERE id_keranjang = $id_keranjang");

if ($update) {
    echo json_encode(['status' => 'success', 'new_qty' => $new_qty]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal update database']);
}
?>