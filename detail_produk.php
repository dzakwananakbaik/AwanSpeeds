<?php
session_start();
include 'db.php';

// 1. Ambil ID Produk dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if (!$id) {
    echo "<script>window.location='beranda.php';</script>";
    exit;
}

// 2. Proses Kirim Ulasan (Jika ada POST)
if (isset($_POST['kirim_ulasan'])) {
    if (!isset($_SESSION['username'])) {
        echo "<script>alert('Login dulu untuk mereview!'); window.location='login.php';</script>";
    } else {
        $user_ulasan = $_SESSION['username'];
        $rating_input = (int) $_POST['rating'];
        $komentar_input = mysqli_real_escape_string($conn, $_POST['komentar']);

        // Cek Duplikat Review
        $cek_duplikat = mysqli_query($conn, "SELECT * FROM ulasan WHERE username='$user_ulasan' AND id_produk='$id'");
        if (mysqli_num_rows($cek_duplikat) > 0) {
            echo "<script>alert('Anda sudah memberikan ulasan untuk produk ini.');</script>";
        } else {
            $query_insert = "INSERT INTO ulasan (id_produk, username, rating, komentar) VALUES ('$id', '$user_ulasan', '$rating_input', '$komentar_input')";
            mysqli_query($conn, $query_insert);
            echo "<script>alert('Terima kasih atas ulasan Anda!'); window.location='detail_produk.php?id=$id';</script>";
        }
    }
}

// 3. Ambil Data Produk
$query = "SELECT * FROM produk WHERE id_p = $id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) === 0) {
    echo "<script>window.location='beranda.php';</script>";
    exit;
}
$p = mysqli_fetch_assoc($result);

$produk = [
    'id' => $p['id_p'],
    'title' => $p['nama_p'],
    'price' => $p['harga_p'],
    'desc' => $p['deksripsi_p'],
    'cat' => $p['kategori_p'],
    'img' => $p['foto_p']
];

// 4. Ambil Data Rating (Rata-rata & Jumlah)
$query_stat = "SELECT AVG(rating) as rata_rata, COUNT(*) as total FROM ulasan WHERE id_produk = $id";
$result_stat = mysqli_query($conn, $query_stat);
$stat = mysqli_fetch_assoc($result_stat);

// FIX: Gunakan (float) agar tidak error jika belum ada rating
$rata_rata = round((float) $stat['rata_rata'], 1);
$total_ulasan = $stat['total'];

// 5. Ambil Daftar Ulasan (Join dengan tabel profil untuk foto & nama user)
$query_list = "SELECT u.*, p.foto, p.nama_lengkap 
               FROM ulasan u 
               LEFT JOIN profil p ON u.username = p.username 
               WHERE u.id_produk = $id 
               ORDER BY u.tanggal DESC";
$result_list = mysqli_query($conn, $query_list);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['title']) ?> - AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            color: #333;
        }

        /* Layout Utama */
        .main-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        /* Kolom Gambar */
        .image-section {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
            position: sticky;
            top: 100px;
        }

        .image-section img {
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
        }

        /* Kolom Detail */
        .detail-section {
            flex: 1.2;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
        }

        .category-tag {
            display: inline-block;
            background: #fff0f1;
            color: #e63946;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            align-self: flex-start;
        }

        h1 {
            margin: 0 0 5px 0;
            font-size: 32px;
            color: #222;
            line-height: 1.3;
        }

        /* Rating Header */
        .rating-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: #f1c40f;
            font-size: 18px;
        }

        .rating-header span {
            color: #888;
            font-size: 14px;
        }

        .price {
            font-size: 28px;
            color: #e63946;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        /* Tombol Aksi Utama */
        .actions-main {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex: 1;
        }

        /* Tombol Keranjang (Merah) */
        .btn-cart {
            background: linear-gradient(135deg, #e63946, #ff4656);
            color: white;
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.3);
        }

        .btn-cart:hover {
            background: linear-gradient(135deg, #d62828, #e63946);
            transform: translateY(-3px);
        }

        /* Tombol Beli Sekarang (Hitam) */
        .btn-buy {
            background: #222;
            color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-buy:hover {
            background: #000;
            transform: translateY(-3px);
        }

        .description {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 40px;
            text-align: justify;
        }

        /* Tombol Kembali (Di Bawah) */
        .action-back {
            margin-top: auto;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .btn-back {
            background: #f1f1f1;
            color: #333;
            width: 100%;
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        /* === Review Section === */
        .review-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .review-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .review-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .review-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .review-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-family: 'Poppins';
            margin: 10px 0;
            box-sizing: border-box;
        }

        .review-form select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn-submit {
            background: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-submit:hover {
            background: #000;
        }

        .review-item {
            display: flex;
            gap: 15px;
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 0;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #eee;
            background-color: #fff;
            /* Background putih */
        }

        .review-content {
            flex: 1;
        }

        .review-content h4 {
            margin: 0;
            font-size: 16px;
            color: #333;
        }

        .review-content .stars {
            color: #f1c40f;
            font-size: 14px;
            margin: 5px 0;
        }

        .review-content .date {
            font-size: 12px;
            color: #999;
        }

        .review-content p {
            margin: 8px 0 0;
            color: #555;
            font-size: 15px;
            line-height: 1.5;
        }

        .no-reviews {
            text-align: center;
            color: #888;
            padding: 20px;
            font-style: italic;
        }

        /* Footer */
        footer {
            text-align: center;
            width: 100%;
            margin-top: 40px;
            padding: 20px 0;
            font-size: 14px;
            color: #666;
            background: transparent;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .image-section {
                position: static;
                width: 100%;
                box-sizing: border-box;
            }

            .detail-section {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="main-container">
        <div class="image-section">
            <img src="<?= htmlspecialchars($produk['img']) ?>" alt="<?= htmlspecialchars($produk['title']) ?>">
        </div>

        <div class="detail-section">
            <span
                class="category-tag"><?= !empty($produk['cat']) ? htmlspecialchars($produk['cat']) : 'Aksesoris' ?></span>
            <h1><?= htmlspecialchars($produk['title']) ?></h1>

            <div class="rating-header">
                <i style="font-style:normal;">★</i> <?= $rata_rata > 0 ? $rata_rata : '0.0' ?>
                <span>(<?= $total_ulasan ?> Ulasan)</span>
            </div>

            <div class="price">Rp <?= number_format($produk['price'], 0, ',', '.') ?></div>

            <div class="actions-main">
                <button class="btn btn-cart" onclick="addToCart(<?= $produk['id'] ?>)">
                    <span>🛒</span> Masukkan Keranjang
                </button>
                <button class="btn btn-buy" onclick="buyNow(<?= $produk['id'] ?>)">
                    <span>⚡</span> Beli Sekarang
                </button>
            </div>

            <div class="description">
                <h3 style="margin-bottom:10px; font-size:18px;">Deskripsi Produk</h3>
                <?= nl2br(htmlspecialchars($produk['desc'])) ?>
            </div>

            <div class="action-back">
                <button class="btn btn-back" onclick="window.location.href='beranda.php'">
                    <span>⬅</span> Kembali
                </button>
            </div>
        </div>
    </div>

    <div class="review-container">
        <div class="review-box">
            <div class="review-title">Ulasan Pelanggan</div>

            <div class="review-list">
                <?php if (mysqli_num_rows($result_list) > 0): ?>
                    <?php while ($rev = mysqli_fetch_assoc($result_list)):
                        // LOGIKA FOTO PROFIL (Default jika kosong)
                        $foto_user = "https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png";
                        if (!empty($rev['foto']) && file_exists("uploads/" . $rev['foto'])) {
                            $foto_user = "uploads/" . $rev['foto'];
                        }

                        $nama_user = !empty($rev['nama_lengkap']) ? $rev['nama_lengkap'] : $rev['username'];
                        ?>
                        <div class="review-item">
                            <img src="<?= $foto_user ?>" class="review-avatar" alt="User">
                            <div class="review-content">
                                <h4><?= htmlspecialchars($nama_user) ?></h4>
                                <div class="stars">
                                    <?php for ($i = 0; $i < $rev['rating']; $i++)
                                        echo "★"; ?>
                                    <span style="color:#ddd;"><?php for ($i = $rev['rating']; $i < 5; $i++)
                                        echo "★"; ?></span>
                                </div>
                                <p><?= htmlspecialchars($rev['komentar']) ?></p>
                                <span class="date"><?= date('d M Y, H:i', strtotime($rev['tanggal'])) ?></span>

                                <?php if (!empty($rev['balasan_admin'])): ?>
                                    <div
                                        style="margin-top:10px; background:#f1f8ff; padding:10px; border-radius:8px; border-left:3px solid #007bff;">
                                        <strong style="color:#007bff; font-size:13px;">Respon Penjual:</strong>
                                        <p style="margin:5px 0 0; font-size:14px; color:#333;">
                                            <?= htmlspecialchars($rev['balasan_admin']) ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-reviews">Belum ada ulasan untuk produk ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer>&copy; 2035 AwanSpeeds Motorshop. All rights reserved.</footer>

    <script>
        // Masukkan Keranjang (Tanpa Alert, Update Badge)
        function addToCart(id) {
            fetch('tambah_keranjang.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'login_required') {
                        alert(data.message);
                        window.location.href = 'login.php';
                    } else if (data.status === 'success') {
                        // Update angka keranjang
                        const badge = document.getElementById('cart-count');
                        if (badge) {
                            badge.innerText = data.new_total;
                            badge.style.transform = "scale(1.5)";
                            setTimeout(() => badge.style.transform = "scale(1)", 200);
                        }
                        // Tidak ada alert sukses
                    } else {
                        alert("❌ " + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Beli Sekarang (Langsung ke Checkout)
        function buyNow(id) {
            fetch('tambah_keranjang.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'login_required') {
                        alert(data.message);
                        window.location.href = 'login.php';
                    } else if (data.status === 'success') {
                        // Kirim form otomatis ke checkout
                        var form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'checkout.php';

                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'selected_items[]';
                        input.value = data.id_keranjang;

                        form.appendChild(input);
                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        alert("❌ " + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    </script>

</body>

</html>