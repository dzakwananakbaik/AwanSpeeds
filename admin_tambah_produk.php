<?php
session_start();
include 'db.php';

// 1. Cek Login & Role Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Proses Simpan Produk
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = (int) $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Upload Gambar
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $fotobaru = date('dmYHis') . $foto;
    $path = "uploads/" . $fotobaru; // Simpan di folder uploads agar lebih rapi (sesuai struktur sebelumnya)

    // Buat folder uploads jika belum ada
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    if (move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO produk (nama_p, kategori_p, harga_p, deksripsi_p, foto_p) VALUES ('$nama', '$kategori', '$harga', '$deskripsi', '$fotobaru')"; // Simpan nama file saja di DB
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Produk berhasil ditambahkan!'); window.location='admin_produk.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal upload gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Produk | Admin</title>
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

        /* --- CONTENT --- */
        .content {
            padding: 30px;
            display: flex;
            justify-content: center;
        }

        /* --- FORM STYLE --- */
        .container {
            width: 100%;
            max-width: 600px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: 'Poppins';
        }

        .btn-save {
            background: #e63946;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: #c72b38;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #777;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-back:hover {
            color: #333;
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
            <div class="container">
                <h2>Tambah Produk Baru</h2>
                <form method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori">
                            <option value="Aksesoris">Aksesoris</option>
                            <option value="Helm">Helm</option>
                            <option value="Sparepart">Sparepart</option>
                            <option value="Variasi">Variasi</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="5" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Produk</label>
                        <input type="file" name="foto" required>
                    </div>

                    <button type="submit" name="simpan" class="btn-save">Simpan Produk</button>
                    <a href="admin_produk.php" class="btn-back">Batal & Kembali</a>
                </form>
            </div>
        </div>
    </div>

</body>

</html>