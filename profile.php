<?php
session_start();
include 'db.php';

// Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$msg = "";

// Tentukan Link Kembali (Admin -> Dashboard, User -> Beranda)
$link_kembali = "beranda.php";
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $link_kembali = "admin_dashboard.php";
}

// == 1. PROSES UPDATE PROFIL ==
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);

    $cek = mysqli_query($conn, "SELECT * FROM profil WHERE username='$username'");
    $foto_nama = "";

    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);

        $file_name_clean = str_replace(' ', '_', $_FILES['foto']['name']);
        $foto_baru = time() . '_' . $file_name_clean;
        $target_file = $target_dir . $foto_baru;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto_nama = $foto_baru;
        } else {
            $msg = "<div class='alert error'>⚠️ Gagal mengupload foto.</div>";
        }
    }

    if (mysqli_num_rows($cek) > 0) {
        $query = "UPDATE profil SET nama_lengkap='$nama', no_hp='$hp'";
        if ($foto_nama != "")
            $query .= ", foto='$foto_nama'";
        $query .= " WHERE username='$username'";
    } else {
        $foto_fix = ($foto_nama != "") ? $foto_nama : ""; // Kosongkan jika tidak upload
        $query = "INSERT INTO profil (username, nama_lengkap, no_hp, foto) VALUES ('$username', '$nama', '$hp', '$foto_fix')";
    }

    if (mysqli_query($conn, $query)) {
        $msg = "<div class='alert success'>✅ Profil berhasil diperbarui!</div>";
    } else {
        $msg = "<div class='alert error'>❌ Gagal update: " . mysqli_error($conn) . "</div>";
    }
}

// == 2. AMBIL DATA PROFIL ==
$query_view = "SELECT l.email, p.nama_lengkap, p.no_hp, p.foto 
               FROM login l 
               LEFT JOIN profil p ON l.username = p.username 
               WHERE l.username = '$username'";
$result_view = mysqli_query($conn, $query_view);
$data = mysqli_fetch_assoc($result_view);

$nama_view = $data['nama_lengkap'] ?? "";
$hp_view = $data['no_hp'] ?? "";
$email_view = $data['email'];

// LOGIKA FOTO PROFIL (Sama dengan Navbar)
$foto_view = "https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png"; // Default URL
if (!empty($data['foto']) && file_exists("uploads/" . $data['foto'])) {
    $foto_view = "uploads/" . $data['foto'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .header-bg {
            background: linear-gradient(135deg, #111, #333);
            height: 120px;
            position: relative;
        }

        .profile-content {
            padding: 0 30px 30px;
            text-align: center;
            margin-top: -60px;
        }

        .img-container {
            position: relative;
            display: inline-block;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        h2 {
            margin: 15px 0 5px;
            color: #e63946;
        }

        .username-tag {
            color: #777;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 20px;
            display: block;
        }

        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus {
            border-color: #e63946;
            outline: none;
        }

        .readonly {
            background: #eee;
            color: #777;
            cursor: not-allowed;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-save,
        .btn-logout {
            flex: 1;
            padding: 12px 0;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            border: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-save {
            background: #e63946;
            color: white;
        }

        .btn-save:hover {
            background: #c72b38;
            transform: translateY(-2px);
        }

        .btn-logout {
            background: #333;
            color: white;
        }

        .btn-logout:hover {
            background: #111;
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .upload-btn-wrapper {
            position: absolute;
            bottom: 0;
            right: 0;
            left: 0;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            font-size: 11px;
            padding: 4px;
            cursor: pointer;
            text-align: center;
            opacity: 0;
            transition: 0.3s;
        }

        .img-container:hover .upload-btn-wrapper {
            opacity: 1;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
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
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <a href="<?= $link_kembali ?>" class="btn-back-arrow" title="Kembali">&#8592;</a>
            <h3 style="margin:0;">Edit Profil</h3>
        </div>

        <div class="profile-card">
            <div class="header-bg"></div>
            <div class="profile-content">
                <?= $msg ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="img-container">
                        <img src="<?= $foto_view ?>" alt="Foto Profil" id="previewFoto">
                        <label class="upload-btn-wrapper">
                            Ubah Foto
                            <input type="file" name="foto" style="display:none;" onchange="previewImage(this)">
                        </label>
                    </div>
                    <h2><?= htmlspecialchars($nama_view ?: $username) ?></h2>
                    <span class="username-tag">@<?= htmlspecialchars($username) ?></span>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" value="<?= htmlspecialchars($email_view) ?>" class="readonly" readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($nama_view) ?>"
                            placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label>No. Handphone</label>
                        <input type="text" name="hp" value="<?= htmlspecialchars($hp_view) ?>"
                            placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="action-buttons">
                        <a href="logout.php" class="btn-logout">Logout</a>
                        <button type="submit" class="btn-save">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('previewFoto').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>