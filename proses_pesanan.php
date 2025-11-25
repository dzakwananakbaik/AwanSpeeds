<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || !isset($_POST['buat_pesanan'])) {
    header("Location: beranda.php");
    exit();
}

$username = $_SESSION['username'];

$nama_penerima = mysqli_real_escape_string($conn, $_POST['nama_penerima']);
$no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
$pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
$pengiriman = mysqli_real_escape_string($conn, $_POST['pengiriman']);
$pembayaran = mysqli_real_escape_string($conn, $_POST['pembayaran']);
$total_harga = (int) $_POST['total_harga'];
$items_to_checkout = $_POST['items'];

if (empty($items_to_checkout)) {
    echo "<script>alert('Tidak ada barang yang diproses.'); window.location='keranjang.php';</script>";
    exit();
}

// == LOGIKA STATUS AWAL ==
// Jika metode pembayaran mengandung kata "COD", status langsung 'Diproses'
// Gunakan stripos agar tidak case-sensitive (huruf besar/kecil tidak masalah)
$status_awal = (stripos($pembayaran, 'COD') !== false) ? 'Diproses' : 'Menunggu Pembayaran';

$query_header = "INSERT INTO pesanan (username, nama_penerima, no_telp, total_harga, alamat_pengiriman, opsi_pengiriman, metode_pembayaran, pesan_penjual, status_pesanan) 
                 VALUES ('$username', '$nama_penerima', '$no_telp', '$total_harga', '$alamat', '$pengiriman', '$pembayaran', '$pesan', '$status_awal')";

if (mysqli_query($conn, $query_header)) {
    $id_pesanan_baru = mysqli_insert_id($conn);

    foreach ($items_to_checkout as $id_keranjang) {
        $id_keranjang = (int) $id_keranjang;
        $q_item = mysqli_query($conn, "SELECT k.id_produk, k.qty, p.harga_p FROM keranjang k JOIN produk p ON k.id_produk = p.id_p WHERE k.id_keranjang = $id_keranjang");

        if ($row = mysqli_fetch_assoc($q_item)) {
            $id_produk = $row['id_produk'];
            $qty = $row['qty'];
            $harga = $row['harga_p'];
            $subtotal = $qty * $harga;

            mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_produk, qty, harga_satuan, subtotal) 
                                 VALUES ('$id_pesanan_baru', '$id_produk', '$qty', '$harga', '$subtotal')");
        }
    }

    $ids_string = implode(',', array_map('intval', $items_to_checkout));
    mysqli_query($conn, "DELETE FROM keranjang WHERE id_keranjang IN ($ids_string)");

    header("Location: detail_pesanan.php?id=" . $id_pesanan_baru);
    exit();

} else {
    echo "Error: " . mysqli_error($conn);
}
?>