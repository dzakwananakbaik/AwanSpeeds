<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$username = $_SESSION['username'];

// --- LOGIKA PENGAJUAN PEMBATALAN (BARU) ---
if (isset($_POST['ajukan_batal'])) {
    // Set request_batal jadi 1
    mysqli_query($conn, "UPDATE pesanan SET request_batal = 1 WHERE id_pesanan = '$id_pesanan'");
    echo "<script>alert('Permintaan pembatalan dikirim. Menunggu persetujuan admin.'); window.location='detail_pesanan.php?id=$id_pesanan';</script>";
}

// --- LOGIKA KIRIM ULASAN ---
if (isset($_POST['kirim_ulasan'])) {
    $id_produk_ulasan = (int) $_POST['id_produk'];
    $rating_input = (int) $_POST['rating'];
    $komentar_input = mysqli_real_escape_string($conn, $_POST['komentar']);

    $cek = mysqli_query($conn, "SELECT * FROM ulasan WHERE username='$username' AND id_produk='$id_produk_ulasan'");
    if (mysqli_num_rows($cek) == 0) {
        $query_insert = "INSERT INTO ulasan (id_produk, username, rating, komentar) VALUES ('$id_produk_ulasan', '$username', '$rating_input', '$komentar_input')";
        mysqli_query($conn, $query_insert);
        echo "<script>alert('Ulasan berhasil dikirim!'); window.location='detail_pesanan.php?id=$id_pesanan';</script>";
    } else {
        echo "<script>alert('Anda sudah mengulas produk ini.'); window.location='detail_pesanan.php?id=$id_pesanan';</script>";
    }
}

// Ambil Data Pesanan
$query_header = "SELECT * FROM pesanan WHERE id_pesanan = '$id_pesanan' AND username = '$username'";
$result_header = mysqli_query($conn, $query_header);
$order = mysqli_fetch_assoc($result_header);

if (!$order) {
    echo "Pesanan tidak ditemukan.";
    exit();
}

// Cek Status
$is_finished = ($order['status_pesanan'] == 'Selesai');
$is_cancelled = ($order['status_pesanan'] == 'Dibatalkan');
// Bisa batal jika status 'Menunggu Pembayaran' atau 'Diproses'
$can_cancel = in_array($order['status_pesanan'], ['Menunggu Pembayaran', 'Diproses']);

$query_detail = "SELECT d.*, p.nama_p, p.foto_p, p.kategori_p, u.id_ulasan 
                 FROM detail_pesanan d 
                 JOIN produk p ON d.id_produk = p.id_p 
                 LEFT JOIN ulasan u ON u.id_produk = p.id_p AND u.username = '$username'
                 WHERE d.id_pesanan = '$id_pesanan'";
$result_detail = mysqli_query($conn, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #<?= $id_pesanan ?> | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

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
            transition: 0.3s;
        }

        .btn-back-arrow:hover {
            background: #e63946;
            color: white;
            transform: translateX(-5px);
        }

        h2 {
            margin: 0;
            color: #e63946;
        }

        .status-bar {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            color: #e63946;
            border: 1px solid #e63946;
        }

        .info-box {
            margin-bottom: 30px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        .item-row {
            display: flex;
            flex-direction: column;
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .item-main {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .item-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }

        .item-info {
            flex: 1;
        }

        .item-price {
            font-weight: bold;
            color: #e63946;
        }

        /* Review Styles */
        .review-section {
            margin-top: 10px;
            padding-left: 65px;
        }

        .btn-toggle-review {
            background: white;
            border: 1px solid #e63946;
            color: #e63946;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-toggle-review:hover {
            background: #e63946;
            color: white;
        }

        .review-form {
            display: none;
            margin-top: 10px;
            background: #f8f8f8;
            padding: 15px;
            border-radius: 8px;
        }

        .review-form textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: 'Poppins';
        }

        .btn-submit-review {
            background: #333;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .status-reviewed {
            color: green;
            font-size: 12px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* --- STYLE TOMBOL BATAL (BARU) --- */
        .cancel-section {
            margin-top: 40px;
            text-align: center;
            border-top: 2px dashed #ddd;
            padding-top: 20px;
        }

        .btn-cancel {
            background: #dc3545;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-cancel:hover {
            background: #a71d2a;
            transform: translateY(-2px);
        }

        .status-pending-cancel {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            display: inline-block;
            font-weight: bold;
            border: 1px solid #ffeeba;
        }

        .cancel-note {
            font-size: 12px;
            color: #777;
            margin-top: 8px;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <a href="riwayat_pesanan.php" class="btn-back-arrow" title="Kembali">&#8592;</a>
            <h2>Detail Pesanan #<?= $id_pesanan ?></h2>
        </div>

        <div class="status-bar">
            Status: <?= $order['status_pesanan'] ?>
        </div>

        <div class="info-box">
            <strong>Penerima:</strong> <?= htmlspecialchars($order['nama_penerima']) ?>
            (<?= htmlspecialchars($order['no_telp']) ?>)<br>
            <strong>Alamat:</strong> <?= nl2br(htmlspecialchars($order['alamat_pengiriman'])) ?><br>
            <strong>Metode:</strong> <?= $order['metode_pembayaran'] ?> (<?= $order['opsi_pengiriman'] ?>)
        </div>

        <h3>Barang Dipesan</h3>
        <div style="border-top: 2px solid #333;">
            <?php while ($item = mysqli_fetch_assoc($result_detail)): ?>
                <div class="item-row">
                    <div class="item-main">
                        <img src="<?= $item['foto_p'] ?>" class="item-img">
                        <div class="item-info">
                            <div style="font-weight:bold;"><?= $item['nama_p'] ?></div>
                            <div style="font-size:13px; color:#666;">
                                <?= $item['qty'] ?> x Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="item-price">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                    </div>

                    <?php if ($is_finished): ?>
                        <div class="review-section">
                            <?php if (empty($item['id_ulasan'])): ?>
                                <button class="btn-toggle-review" onclick="toggleForm(<?= $item['id_produk'] ?>)">⭐ Beri
                                    Ulasan</button>
                                <div id="form-<?= $item['id_produk'] ?>" class="review-form">
                                    <form method="POST">
                                        <input type="hidden" name="id_produk" value="<?= $item['id_produk'] ?>">
                                        <label style="font-size:12px;">Rating:</label>
                                        <select name="rating">
                                            <option value="5">5</option>
                                            <option value="4">4</option>
                                            <option value="3">3</option>
                                            <option value="2">2</option>
                                            <option value="1">1</option>
                                        </select>
                                        <textarea name="komentar" rows="2" placeholder="Tulis ulasan..." required></textarea>
                                        <button type="submit" name="kirim_ulasan" class="btn-submit-review">Kirim</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="status-reviewed">✅ Produk Sudah Diulas</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>

            <div style="text-align: right; padding: 15px 0; font-size: 18px; font-weight: bold; color: #e63946;">
                Total Tagihan (+Ongkir): Rp <?= number_format($order['total_harga'], 0, ',', '.') ?>
            </div>
        </div>

        <div class="cancel-section">
            <?php if ($order['request_batal'] == 1): ?>
                <div class="status-pending-cancel">
                    ⏳ Permintaan pembatalan sedang ditinjau admin.
                </div>
            <?php elseif ($can_cancel && !$is_cancelled): ?>
                <form method="POST" onsubmit="return confirm('Yakin ingin mengajukan pembatalan pesanan?');">
                    <button type="submit" name="ajukan_batal" class="btn-cancel">❌ Batalkan Pesanan</button>
                </form>
                <div class="cancel-note">*Pembatalan memerlukan persetujuan admin.</div>
            <?php endif; ?>
        </div>

    </div>

    <script>
        function toggleForm(id) {
            var form = document.getElementById('form-' + id);
            form.style.display = (form.style.display === 'block') ? 'none' : 'block';
        }
    </script>
</body>

</html>