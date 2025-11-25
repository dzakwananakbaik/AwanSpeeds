<?php
session_start();

// Jika ada konfirmasi logout lewat GET
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_unset();
    session_destroy();
    header("Location: login.php"); // <-- PERUBAHAN DI SINI: Arahkan ke login.php
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Logout - AwanSpeeds</title>
    <style>
        /* Import Font Poppins agar seragam */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: #1a1a1a;
            /* Background gelap */
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .box {
            background: #2c2c2c;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            width: 320px;
            border: 1px solid #444;
        }

        h2 {
            color: #e63946;
            margin-bottom: 15px;
            font-size: 22px;
        }

        p {
            margin-bottom: 25px;
            color: #ccc;
            font-size: 14px;
        }

        button {
            padding: 10px 20px;
            margin: 0 5px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .yes {
            background: #e63946;
            color: white;
        }

        .yes:hover {
            background: #c72b38;
            transform: translateY(-2px);
        }

        .no {
            background: #555;
            color: white;
        }

        .no:hover {
            background: #444;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Konfirmasi Logout</h2>
        <p>Apakah Anda yakin ingin keluar?</p>

        <button class="yes" onclick="window.location.href='logout.php?confirm=yes'">Ya, Logout</button>

        <button class="no" onclick="window.history.back()">Batal</button>
    </div>

</body>

</html>