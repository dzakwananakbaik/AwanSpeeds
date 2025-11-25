<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil Header Pesanan
$query = "SELECT * FROM pesanan WHERE id_pesanan = '$id_pesanan'";
$result = mysqli_query($conn, $query);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "Pesanan tidak ditemukan.";
    exit();
}

// Ambil Detail Barang
$query_detail = "SELECT d.*, p.nama_p, p.foto_p FROM detail_pesanan d JOIN produk p ON d.id_produk = p.id_p WHERE d.id_pesanan = '$id_pesanan'";
$result_detail = mysqli_query($conn, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #<?= $id_pesanan ?></title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            margin: 0;
            background: #f4f4f4;
        }

        /* --- SIDEBAR (Sama dengan Dashboard) --- */
        .sidebar {
            width: 250px;
            background: #333;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 3000;
        }

        .sidebar h2 {
            color: #e63946;
            text-align: center;
            margin-bottom: 30px;
            margin-top: 0;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e63946;
        }

        /* --- MAIN WRAPPER --- */
        .main-wrapper {
            margin-left: 290px;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR OVERRIDE --- */
        .navbar {
            position: sticky;
            top: 0;
            width: calc(100% - 80px);
            z-index: 2000;
            border-radius: 0 0 0 10px;
            justify-content: flex-end !important;
        }

        .navbar .brand {
            display: none;
        }

        /* --- CONTENT STYLE --- */
        .content {
            padding: 30px;
        }

        .content-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
            color: #e63946;
        }

        .info-box {
            margin-bottom: 30px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }

        .btn-back {
            background: #555;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php" class="active">📦 Kelola Pesanan</a>
        <a href="admin_produk.php">🏍️ Kelola Produk</a>
        <a href="admin_ulasan.php">💬 Ulasan Pembeli</a>
    </div>

    <div class="main-wrapper">

        <?php include 'navbar.php'; ?>

        <div class="content">
            <div class="content-box">
                <div class="header">
                    <h2>Detail Pesanan #<?= $id_pesanan ?></h2>
                    <span>Tanggal: <?= date('d M Y, H:i', strtotime($order['tanggal_pesanan'])) ?></span>
                </div>

                <div class="info-box">
                    <strong>Nama Penerima:</strong> <?= htmlspecialchars($order['nama_penerima']) ?><br>
                    <strong>No. Telp:</strong> <?= htmlspecialchars($order['no_telp']) ?><br>
                    <strong>Alamat:</strong><br>
                    <?= nl2br(htmlspecialchars($order['alamat_pengiriman'])) ?><br><br>
                    <strong>Pengiriman:</strong> <?= $order['opsi_pengiriman'] ?><br>
                    <strong>Pembayaran:</strong> <?= $order['metode_pembayaran'] ?><br>
                    <strong>Catatan:</strong> "<?= htmlspecialchars($order['pesan_penjual']) ?>"
                </div>

                <h3>Daftar Barang</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = mysqli_fetch_assoc($result_detail)): ?>
                            <tr>
                                <td><img src="<?= $item['foto_p'] ?>"></td>
                                <td><?= $item['nama_p'] ?></td>
                                <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                <td><?= $item['qty'] ?></td>
                                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Tagihan (+Ongkir):</td>
                            <td style="color:#e63946; font-weight:bold; font-size:18px;">Rp
                                <?= number_format($order['total_harga'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <a href="admin_dashboard.php" class="btn-back">⬅ Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

</body>

</html>