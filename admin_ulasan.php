<?php
session_start();
include 'db.php';

// Cek Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Proses Simpan Balasan
if (isset($_POST['kirim_balasan'])) {
    $id_ulasan = (int) $_POST['id_ulasan'];
    $balasan = mysqli_real_escape_string($conn, $_POST['balasan']);

    mysqli_query($conn, "UPDATE ulasan SET balasan_admin='$balasan' WHERE id_ulasan='$id_ulasan'");
    echo "<script>alert('Balasan berhasil dikirim!'); window.location='admin_ulasan.php';</script>";
}

// Ambil Semua Ulasan (Gabung dengan tabel produk untuk tahu barang apa yang direview)
$query = "SELECT u.*, p.nama_p, p.foto_p 
          FROM ulasan u 
          JOIN produk p ON u.id_produk = p.id_p 
          ORDER BY u.tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Ulasan | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            margin: 0;
            background: #f4f4f4;
        }

        /* --- SIDEBAR --- */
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

        /* --- WRAPPER --- */
        .main-wrapper {
            margin-left: 290px;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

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

        /* --- CONTENT --- */
        .content {
            padding: 30px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        /* Card Ulasan */
        .review-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border-left: 5px solid #e63946;
            display: flex;
            gap: 20px;
        }

        .prod-img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .review-body {
            flex: 1;
        }

        .user-meta {
            font-size: 14px;
            color: #777;
            margin-bottom: 5px;
        }

        .user-meta strong {
            color: #333;
            font-size: 16px;
        }

        .stars {
            color: #f1c40f;
            font-size: 14px;
        }

        .comment-text {
            font-size: 15px;
            color: #444;
            margin: 10px 0;
            font-style: italic;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
        }

        /* Form Balasan */
        .reply-box {
            margin-top: 15px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        .reply-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins';
            box-sizing: border-box;
        }

        .btn-reply {
            background: #333;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            margin-top: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-reply:hover {
            background: #000;
        }

        .admin-reply-display {
            background: #e8f4fd;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            color: #0056b3;
            margin-top: 10px;
            border: 1px solid #b8daff;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">📦 Kelola Pesanan</a>
        <a href="admin_produk.php">🏍️ Kelola Produk</a>
        <a href="admin_ulasan.php" class="active">💬 Ulasan Pembeli</a>
    </div>

    <div class="main-wrapper">
        <?php include 'navbar.php'; ?>

        <div class="content">
            <h1>💬 Ulasan Pembeli</h1>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="review-card">
                        <img src="<?= $row['foto_p'] ?>" class="prod-img">
                        <div class="review-body">
                            <div class="user-meta">
                                <strong><?= htmlspecialchars($row['username']) ?></strong> -
                                <span><?= htmlspecialchars($row['nama_p']) ?></span>
                                <div class="stars">
                                    <?php for ($i = 0; $i < $row['rating']; $i++)
                                        echo "★"; ?>
                                    <span style="color:#ddd;"><?php for ($i = $row['rating']; $i < 5; $i++)
                                        echo "★"; ?></span>
                                    <small
                                        style="color:#999; margin-left:5px;"><?= date('d M Y', strtotime($row['tanggal'])) ?></small>
                                </div>
                            </div>

                            <div class="comment-text">"<?= htmlspecialchars($row['komentar']) ?>"</div>

                            <?php if (!empty($row['balasan_admin'])): ?>
                                <div class="admin-reply-display">
                                    <strong>Admin:</strong> <?= htmlspecialchars($row['balasan_admin']) ?>
                                </div>
                            <?php else: ?>
                                <div class="reply-box">
                                    <form method="POST" class="reply-form">
                                        <input type="hidden" name="id_ulasan" value="<?= $row['id_ulasan'] ?>">
                                        <textarea name="balasan" rows="2" placeholder="Tulis balasan untuk pembeli ini..."
                                            required></textarea>
                                        <button type="submit" name="kirim_balasan" class="btn-reply">Kirim Balasan</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:#777;">Belum ada ulasan dari pembeli.</p>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>