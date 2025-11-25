<?php
session_start();
include "config.php"; // Pastikan koneksi database benar

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = ($_POST['password']);

    // Ambil data user berdasarkan username
    $query = "SELECT * FROM login WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Set Session
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $row['role']; // Simpan role (admin/user)

        // Cek Role untuk Mengarahkan Halaman
        if ($row['role'] == 'admin') {
            header("Location: admin_dashboard.php"); // Jika Admin, ke Dashboard
        } else {
            header("Location: beranda.php"); // Jika User biasa, ke Beranda
        }
        exit();
    } else {
        $error = "⚠️ Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AwanSpeeds Shop</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e1e1e, #3a3a3a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(255, 0, 0, 0.4);
            width: 380px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #e63946;
        }

        .input-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .input-group label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .input-group input {
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-top: 6px;
            box-sizing: border-box;
        }

        .btn {
            width: 100%;
            background: #e63946;
            border: none;
            padding: 14px;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            box-sizing: border-box;
        }

        .btn:hover {
            background: #d62828;
        }

        .error {
            color: #e63946;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .link {
            margin-top: 12px;
            font-size: 14px;
        }

        .link a {
            color: #e63946;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>🔑 Login AwanSpeeds</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>

        <div class="link">
            Belum punya akun? <a href="register.php">Register di sini</a>
        </div>
    </div>
</body>

</html>