<?php
include_once 'db.php'; // Gunakan include_once agar tidak error jika dipanggil berulang

$loggedIn = isset($_SESSION['username']);
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');

// == DEFAULT VALUES ==
// Menggunakan URL gambar placeholder standar (siluet abu-abu) agar tidak broken jika file lokal tidak ada
$profile_image = "https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png";
$greeting_name = "Tamu";
$role_label = "";
$total_keranjang = 0;

if ($loggedIn) {
    $user_nav = $_SESSION['username'];
    $role_label = $isAdmin ? "Admin" : "User";
    $greeting_name = $user_nav; // Default pakai username

    // 1. Hitung Keranjang (Hanya untuk User Biasa)
    if (!$isAdmin) {
        $query_cart = "SELECT SUM(qty) as total FROM keranjang WHERE username = '$user_nav'";
        $result_cart = mysqli_query($conn, $query_cart);
        if ($result_cart) {
            $data_cart = mysqli_fetch_assoc($result_cart);
            $total_keranjang = $data_cart['total'] ?? 0;
        }
    }

    // 2. Ambil Foto Profil & Nama Lengkap Terbaru
    $query_foto = "SELECT foto, nama_lengkap FROM profil WHERE username = '$user_nav'";
    $result_foto = mysqli_query($conn, $query_foto);

    if ($result_foto && mysqli_num_rows($result_foto) > 0) {
        $data_foto = mysqli_fetch_assoc($result_foto);

        // Jika ada file foto di folder uploads, pakai itu. Jika tidak, tetap pakai default placeholder.
        if (!empty($data_foto['foto']) && file_exists("uploads/" . $data_foto['foto'])) {
            $profile_image = "uploads/" . $data_foto['foto'];
        }

        // Set Nama
        if (!empty($data_foto['nama_lengkap'])) {
            $greeting_name = $data_foto['nama_lengkap'];
        }
    }
}
?>

<style>
    :root {
        --red: #e63946;
        --bg: #111;
        --box: #222;
    }

    .navbar {
        background: var(--bg);
        padding: 18px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 2000;
        box-shadow: 0 5px 12px rgba(255, 0, 0, 0.28);
    }

    .brand {
        color: var(--red);
        font-size: 26px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .nav-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .login-btn,
    .register-btn {
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: bold;
        text-decoration: none;
    }

    .login-btn {
        background: #444;
        color: white;
    }

    .register-btn {
        background: var(--red);
        color: white;
    }

    /* Keranjang & Link Pesanan */
    .cart-container {
        position: relative;
        margin-left: 5px;
    }

    .cart-container img {
        width: 34px;
        cursor: pointer;
    }

    .cart-badge {
        position: absolute;
        top: -5px;
        right: -6px;
        background: var(--red);
        color: white;
        font-size: 12px;
        width: 20px;
        height: 20px;
        padding: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .order-link {
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: 0.3s;
    }

    .order-link:hover {
        color: var(--red);
        transform: translateY(-2px);
    }

    /* Profil & Greeting */
    .profile-section {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    .profile-img {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--red);
        cursor: pointer;
        background-color: #fff;
        /* Background putih biar kalau transparan tetap bagus */
    }

    .user-greeting {
        color: white;
        font-size: 14px;
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .user-greeting strong {
        font-size: 15px;
    }

    .user-greeting small {
        color: #aaa;
        font-size: 12px;
    }
</style>

<div class="navbar">
    <div class="brand">AwanSpeeds</div>

    <div class="nav-right">
        <?php if (!$loggedIn): ?>
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        <?php endif; ?>

        <?php if ($loggedIn && !$isAdmin): ?>
            <a href="riwayat_pesanan.php" class="order-link" title="Lihat Riwayat Pesanan">
                📦 Pesanan
            </a>

            <a href="keranjang.php" class="cart-container">
                <img src="keranjang2.png">
                <span class="cart-badge" id="cart-count"><?= $total_keranjang ?></span>
            </a>
        <?php endif; ?>

        <?php if ($loggedIn): ?>
            <a href="profile.php" class="profile-section">
                <img src="<?= $profile_image ?>" class="profile-img" alt="Profil">

                <div class="user-greeting">
                    <small>Halo <?= $role_label ?>,</small>
                    <strong><?= htmlspecialchars($greeting_name) ?></strong>
                </div>
            </a>
        <?php endif; ?>
    </div>
</div>