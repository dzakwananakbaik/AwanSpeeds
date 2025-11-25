<?php
session_start();
include "config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role_input = mysqli_real_escape_string($conn, $_POST['role']); // "Admin" atau "Pengguna"
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $admin_code = isset($_POST['admin_code']) ? $_POST['admin_code'] : "";

    // Validasi kode admin
    if ($role_input === "Admin" && $admin_code !== "976") {
        $error = "❌ Kode admin salah! Hubungi pemilik sistem.";
    } else {
        $checkUser = mysqli_query($conn, "SELECT * FROM login WHERE username='$username'");
        if (mysqli_num_rows($checkUser) > 0) {
            $error = "⚠️ Username sudah digunakan.";
        } else {

            // Tentukan nilai role untuk database
            $db_role = ($role_input === "Admin") ? 'admin' : 'user';

            // Masukkan ke database
            $query = "INSERT INTO login (email, username, password, role) VALUES ('$email', '$username', '$password', '$db_role')";

            if (mysqli_query($conn, $query)) {
                // PERBAIKAN: Semua role (Admin/User) diarahkan ke login.php
                header("Location: login.php?msg=success");
                exit();
            } else {
                $error = "❌ Gagal registrasi: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AwanSpeeds</title>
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

        .register-container {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(255, 0, 0, 0.4);
            width: 400px;
            text-align: center;
            animation: fadeIn 0.7s ease-in-out;
        }

        h2 {
            color: #e63946;
            margin-bottom: 20px;
        }

        .role-buttons {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }

        .role-btn {
            width: 45%;
            padding: 12px;
            border-radius: 25px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #6c757d;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .role-btn:hover {
            background: #e63946;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(230, 57, 70, 0.5);
        }

        .role-btn.active {
            background: #e63946;
            box-shadow: 0 0 10px rgba(214, 40, 40, 0.7);
            transform: scale(1.05);
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 14px;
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
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(230, 57, 70, 0.3);
        }

        .btn:hover {
            background: #d62828;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(214, 40, 40, 0.6);
        }

        .btn:active {
            transform: translateY(1px);
            box-shadow: 0 4px 8px rgba(214, 40, 40, 0.5);
        }

        .error {
            color: #e63946;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .success {
            color: green;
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

        .link a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h2>📝 Register AwanSpeeds</h2>

        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" id="registerForm">
            <div class="role-buttons">
                <button type="button" id="userBtn" class="role-btn active">Pengguna</button>
                <button type="button" id="adminBtn" class="role-btn">Admin</button>
            </div>

            <input type="hidden" name="role" id="role" value="Pengguna">

            <div id="adminCodeGroup" class="input-group" style="display:none;">
                <label>Kode Admin</label>
                <input type="password" name="admin_code" placeholder="Masukkan kode admin">
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>
            </div>
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn">Register</button>

            <div class="link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </form>
    </div>

    <script>
        const userBtn = document.getElementById('userBtn');
        const adminBtn = document.getElementById('adminBtn');
        const roleInput = document.getElementById('role');
        const adminCodeGroup = document.getElementById('adminCodeGroup');

        // Link login tidak perlu diubah dinamis lagi karena sudah satu pintu
        // const loginLink = document.querySelector('.link a'); 

        userBtn.onclick = () => {
            userBtn.classList.add('active');
            adminBtn.classList.remove('active');
            roleInput.value = "Pengguna";
            adminCodeGroup.style.display = "none";
        }

        adminBtn.onclick = () => {
            adminBtn.classList.add('active');
            userBtn.classList.remove('active');
            roleInput.value = "Admin";
            adminCodeGroup.style.display = "block";
        }
    </script>
</body>

</html>