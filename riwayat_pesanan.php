<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Ambil semua pesanan user ini, urutkan dari yang terbaru
$query = "SELECT * FROM pesanan WHERE username = '$username' ORDER BY tanggal_pesanan DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        /* --- HEADER DENGAN TOMBOL KEMBALI --- */
        .page-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn-back-arrow {
            background: white;
            color: #333;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .btn-back-arrow:hover {
            background: #e63946;
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 6px 15px rgba(230, 57, 70, 0.4);
        }

        h2 {
            color: #e63946;
            margin: 0;
            /* Margin diatur oleh parent .page-header */
            border-bottom: 2px solid #e63946;
            display: inline-block;
            padding-bottom: 5px;
        }

        /* ------------------------------------- */

        /* Kartu Pesanan */
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border-left: 5px solid #e63946;
            transition: transform 0.2s;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .order-id {
            font-weight: bold;
            color: #333;
        }

        .order-date {
            color: #777;
            font-size: 14px;
        }

        .order-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-price {
            font-size: 18px;
            font-weight: bold;
            color: #e63946;
        }

        /* Badge Status */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-Menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-Diproses {
            background: #cce5ff;
            color: #004085;
        }

        .status-Dikirim {
            background: #d4edda;
            color: #155724;
        }

        .status-Selesai {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-Dibatalkan {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-detail {
            background: #333;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background: #000;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: #777;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container">

        <div class="page-header">
            <a href="beranda.php" class="btn-back-arrow" title="Kembali ke Beranda">&#8592;</a>
            <h2>📜 Riwayat Pesanan</h2>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Pesanan #<?= $row['id_pesanan'] ?></div>
                            <div class="order-date"><?= date('d M Y, H:i', strtotime($row['tanggal_pesanan'])) ?></div>
                        </div>
                        <span class="status-badge status-<?= explode(' ', $row['status_pesanan'])[0] ?>">
                            <?= $row['status_pesanan'] ?>
                        </span>
                    </div>
                    <div class="order-info">
                        <div>
                            <div style="font-size:13px; color:#777;">Total Tagihan</div>
                            <div class="total-price">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></div>
                        </div>
                        <a href="detail_pesanan.php?id=<?= $row['id_pesanan'] ?>" class="btn-detail">Lihat Detail Barang ➡️</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <h3>Belum ada pesanan.</h3>
                <a href="beranda.php" style="color:#e63946; font-weight:bold;">Mulai Belanja Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>