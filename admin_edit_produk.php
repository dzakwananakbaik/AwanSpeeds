<?php
session_start();
include 'db.php';

// 1. Cek Login & Role Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Ambil ID Produk dari URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: admin_produk.php");
    exit();
}

// 3. Ambil Data Produk Lama
$query = "SELECT * FROM produk WHERE id_p = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='admin_produk.php';</script>";
    exit();
}

// 4. Proses Update Data
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = (int) $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $foto_lama = $_POST['foto_lama'];

    // Cek Upload Foto Baru
    if ($_FILES['foto']['error'] === 4) {
        $foto_baru = $foto_lama;
    } else {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $foto_baru = date('dmYHis') . $foto;
        $path = $foto_baru;

        if (move_uploaded_file($tmp, $path)) {
            if (file_exists($foto_lama))
                unlink($foto_lama);
        } else {
            echo "<script>alert('Gagal upload gambar!');</script>";
            exit;
        }
    }

    // Update Database
    $query_update = "UPDATE produk SET 
                     nama_p = '$nama',
                     kategori_p = '$kategori',
                     harga_p = '$harga',
                     deksripsi_p = '$deskripsi',
                     foto_p = '$foto_baru'
                     WHERE id_p = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Produk berhasil diupdate!'); window.location='admin_produk.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Produk | Admin</title>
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

        .current-img {
            width: 100px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .btn-save {
            background: #ffc107;
            color: #333;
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
            background: #e0a800;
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
                <h2>Edit Produk</h2>
                <form method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="foto_lama" value="<?= $data['foto_p'] ?>">

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama_p']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori">
                            <option value="Aksesoris" <?= $data['kategori_p'] == 'Aksesoris' ? 'selected' : '' ?>>Aksesoris
                            </option>
                            <option value="Helm" <?= $data['kategori_p'] == 'Helm' ? 'selected' : '' ?>>Helm</option>
                            <option value="Sparepart" <?= $data['kategori_p'] == 'Sparepart' ? 'selected' : '' ?>>Sparepart
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" value="<?= $data['harga_p'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="5"
                            required><?= htmlspecialchars($data['deksripsi_p']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Produk</label>
                        <div style="margin-bottom:10px;">
                            <img src="<?= $data['foto_p'] ?>" class="current-img">
                            <br><small style="color:#777;">Foto saat ini</small>
                        </div>
                        <input type="file" name="foto">
                        <small style="color:#e63946; display:block; margin-top:5px;">*Biarkan kosong jika tidak ingin
                            mengganti foto</small>
                    </div>

                    <button type="submit" name="update" class="btn-save">Update Produk</button>
                    <a href="admin_produk.php" class="btn-back">Batal & Kembali</a>
                </form>
            </div>
        </div>
    </div>

</body>

</html>