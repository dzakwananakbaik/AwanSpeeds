<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// PROSES UPDATE STATUS & PEMBATALAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pesanan = (int) $_POST['id_pesanan'];

    if (isset($_POST['update_status'])) {
        // Update Status Biasa
        $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
        mysqli_query($conn, "UPDATE pesanan SET status_pesanan='$status_baru' WHERE id_pesanan='$id_pesanan'");
    } elseif (isset($_POST['action_batal'])) {
        // Handle Request Batal
        if ($_POST['action_batal'] == 'setujui') {
            // Set status jadi Dibatalkan, reset request_batal jadi 0 (karena sudah diproses)
            mysqli_query($conn, "UPDATE pesanan SET status_pesanan='Dibatalkan', request_batal=0 WHERE id_pesanan='$id_pesanan'");
        } elseif ($_POST['action_batal'] == 'tolak') {
            // Cuma reset request_batal jadi 0, status tetap
            mysqli_query($conn, "UPDATE pesanan SET request_batal=0 WHERE id_pesanan='$id_pesanan'");
        }
    }
    header("Location: admin_dashboard.php");
    exit();
}

$query = "SELECT * FROM pesanan ORDER BY request_batal DESC, tanggal_pesanan DESC"; // Prioritaskan request batal di atas
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            margin: 0;
            background: #f4f4f4;
        }

        .sidebar {
            width: 250px;
            background: #333;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .sidebar a.active {
            background: #e63946;
        }

        .main-wrapper {
            margin-left: 290px;
            width: 100%;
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

        .content {
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #333;
            color: white;
        }

        /* Notif Request Batal */
        .req-cancel {
            background: #fff3cd;
            padding: 5px 10px;
            border-radius: 5px;
            color: #856404;
            font-weight: bold;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 5px;
        }

        .btn-approve {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-reject {
            background: #28a745;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2 style="color:#e63946; text-align:center;">Admin Panel</h2>
        <a href="admin_dashboard.php" class="active">📦 Kelola Pesanan</a>
        <a href="admin_produk.php">🏍️ Kelola Produk</a>
        <a href="admin_ulasan.php">💬 Ulasan Pembeli</a>
    </div>

    <div class="main-wrapper">
        <?php include 'navbar.php'; ?>
        <div class="content">
            <h1>Daftar Pesanan Masuk</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Penerima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr style="<?= $row['request_batal'] == 1 ? 'background:#fff8e1;' : '' ?>">
                            <td>#<?= $row['id_pesanan'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_penerima']) ?></strong><br>
                                <small>Total: Rp <?= number_format($row['total_harga']) ?></small>
                            </td>
                            <td>
                                <?php if ($row['request_batal'] == 1): ?>
                                    <div class="req-cancel">⚠️ Minta Batal</div><br>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                                        <button type="submit" name="action_batal" value="setujui" class="btn-approve"
                                            onclick="return confirm('Setujui pembatalan?')">Setujui</button>
                                        <button type="submit" name="action_batal" value="tolak"
                                            class="btn-reject">Tolak</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST">
                                        <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <?php
                                            $statuses = ['Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
                                            foreach ($statuses as $st) {
                                                $selected = ($row['status_pesanan'] == $st) ? 'selected' : '';
                                                echo "<option value='$st' $selected>$st</option>";
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td><a href="admin_detail_pesanan.php?id=<?= $row['id_pesanan'] ?>">Lihat</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>