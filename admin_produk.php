<?php
session_start();
include 'db.php';

// Cek Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM produk ORDER BY id_p DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Produk | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            margin: 0;
            background: #f4f4f4;
        }

        /* SIDEBAR */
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

        /* MAIN WRAPPER */
        .main-wrapper {
            margin-left: 290px;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR OVERRIDE */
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

        /* CONTENT */
        .content {
            padding: 30px;
        }

        /* Header Action */
        .header-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #333;
            margin: 0;
            font-size: 24px;
        }

        .btn-add {
            background: #e63946;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(230, 57, 70, 0.3);
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn-add:hover {
            background: #c72b38;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(230, 57, 70, 0.4);
        }

        /* === GRID PRODUK (Compact Style) === */
        .product-grid {
            display: grid;
            /* Ubah ukuran minmax jadi lebih kecil (180px) */
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1px solid #eee;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #e63946;
        }

        .card img {
            width: 100%;
            height: 140px;
            /* Tinggi gambar diperkecil */
            object-fit: cover;
            border-bottom: 1px solid #f0f0f0;
        }

        .card-content {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .category {
            display: inline-block;
            background: #fff0f1;
            color: #e63946;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 8px;
            align-self: flex-start;
            text-transform: uppercase;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 14px;
            /* Font judul diperkecil */
            color: #333;
            line-height: 1.4;
            font-weight: 600;
        }

        .price {
            font-size: 15px;
            /* Font harga diperkecil */
            font-weight: bold;
            color: #e63946;
            margin-bottom: 12px;
        }

        /* ACTIONS (Edit & Hapus) */
        .actions {
            margin-top: auto;
            display: flex;
            gap: 8px;
        }

        .btn-action {
            flex: 1;
            padding: 8px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
            /* Font tombol diperkecil */
            text-align: center;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #fff8e1;
            color: #f39c12;
            border: 1px solid #f39c12;
        }

        .btn-edit:hover {
            background: #f39c12;
            color: white;
        }

        .btn-del {
            background: #fff5f5;
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .btn-del:hover {
            background: #dc3545;
            color: white;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">📦 Kelola Pesanan</a>
        <a href="admin_produk.php" class="active">🏍️ Kelola Produk</a>
        <a href="admin_ulasan.php">💬 Ulasan Pembeli</a>
    </div>

    <div class="main-wrapper">

        <?php include 'navbar.php'; ?>

        <div class="content">
            <div class="header-action">
                <h1>Daftar Produk</h1>
                <a href="admin_tambah_produk.php" class="btn-add">
                    <span>+</span> Tambah Produk
                </a>
            </div>

            <div class="product-grid">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <img src="<?= htmlspecialchars($row['foto_p']) ?>" alt="<?= htmlspecialchars($row['nama_p']) ?>">

                        <div class="card-content">
                            <span class="category"><?= htmlspecialchars($row['kategori_p']) ?></span>
                            <h3><?= htmlspecialchars($row['nama_p']) ?></h3>
                            <div class="price">Rp <?= number_format($row['harga_p'], 0, ',', '.') ?></div>

                            <div class="actions">
                                <a href="admin_edit_produk.php?id=<?= $row['id_p'] ?>" class="btn-action btn-edit">
                                    ✏️ Edit
                                </a>
                                <a href="admin_hapus_produk.php?id=<?= $row['id_p'] ?>" class="btn-action btn-del"
                                    onclick="return confirm('Yakin ingin menghapus produk ini? Data tidak bisa dikembalikan.')">
                                    🗑️ Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        </div>
    </div>

</body>

</html>