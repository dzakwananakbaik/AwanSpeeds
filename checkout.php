<?php
session_start();
include 'db.php';

// 1. Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// 2. Ambil data profil user
$query_profil = "SELECT nama_lengkap, no_hp FROM profil WHERE username = '$username'";
$result_profil = mysqli_query($conn, $query_profil);
$profil = mysqli_fetch_assoc($result_profil);

$nama_default = $profil['nama_lengkap'] ?? "";
$hp_default = $profil['no_hp'] ?? "";

// 3. Cek Barang Terpilih
if (!isset($_POST['selected_items']) || empty($_POST['selected_items'])) {
    echo "<script>alert('Pilih minimal satu barang untuk checkout!'); window.location='keranjang.php';</script>";
    exit();
}

$selected_ids = $_POST['selected_items'];
$ids_string = implode(',', array_map('intval', $selected_ids));

$query = "SELECT k.id_keranjang, k.qty, k.id_produk, p.nama_p, p.harga_p, p.foto_p 
          FROM keranjang k 
          JOIN produk p ON k.id_produk = p.id_p 
          WHERE k.id_keranjang IN ($ids_string) AND k.username = '$username'";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
            display: flex;
            gap: 30px;
        }

        .left-column {
            flex: 2;
        }

        .right-column {
            flex: 1;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        h3 {
            margin-top: 0;
            color: #e63946;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins';
            box-sizing: border-box;
        }

        .checkout-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .checkout-item img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .item-info {
            flex: 1;
        }

        .item-total {
            font-weight: bold;
            color: #e63946;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #555;
        }

        .grand-total {
            font-size: 20px;
            font-weight: bold;
            color: #e63946;
            border-top: 2px dashed #ddd;
            padding-top: 15px;
            margin-top: 15px;
        }

        .btn-confirm {
            background: #e63946;
            color: white;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-confirm:hover {
            background: #c72b38;
            transform: translateY(-2px);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #777;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <form action="proses_pesanan.php" method="POST" style="display: contents;">

            <div class="left-column">

                <div class="card">
                    <h3>👤 Informasi Penerima</h3>
                    <div class="form-group">
                        <label>Nama Penerima</label>
                        <input type="text" name="nama_penerima" placeholder="Nama Lengkap Penerima"
                            value="<?= htmlspecialchars($nama_default) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon / WhatsApp</label>
                        <input type="number" name="no_telp" placeholder="08xxxxxxxxxx"
                            value="<?= htmlspecialchars($hp_default) ?>" required>
                    </div>
                </div>

                <div class="card">
                    <h3>📍 Alamat Pengiriman</h3>
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" rows="3"
                            placeholder="Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos"
                            required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Pesan untuk Penjual (Opsional)</label>
                        <input type="text" name="pesan" placeholder="Contoh: Tolong packing yang aman...">
                    </div>
                </div>

                <div class="card">
                    <h3>📦 Produk Dipesan</h3>
                    <?php
                    $grand_total = 0;
                    $item_list_hidden = [];
                    while ($row = mysqli_fetch_assoc($result)):
                        $subtotal = $row['harga_p'] * $row['qty'];
                        $grand_total += $subtotal;
                        $item_list_hidden[] = $row['id_keranjang'];
                        ?>
                        <div class="checkout-item">
                            <img src="<?= $row['foto_p'] ?>" alt="Produk">
                            <div class="item-info">
                                <div style="font-weight:600;"><?= $row['nama_p'] ?></div>
                                <div style="color:#777; font-size:13px;"><?= $row['qty'] ?> x Rp
                                    <?= number_format($row['harga_p'], 0, ',', '.') ?></div>
                            </div>
                            <div class="item-total">Rp <?= number_format($subtotal, 0, ',', '.') ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="right-column">
                <div class="card">
                    <h3>💳 Pembayaran</h3>

                    <div class="form-group">
                        <label>Opsi Pengiriman</label>
                        <select name="pengiriman" id="selectPengiriman" required>
                            <option value="JNE - Reguler" data-ongkir="15000">JNE - Reguler (Rp 15.000)</option>
                            <option value="J&T - Express" data-ongkir="18000">J&T - Express (Rp 18.000)</option>
                            <option value="SiCepat - Halu" data-ongkir="12000">SiCepat - Halu (Rp 12.000)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="pembayaran" required>
                            <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                            <option value="Transfer Bank (BRI)">Transfer Bank (BRI)</option>
                            <option value="E-Wallet (Dana/OVO)">E-Wallet (Dana/OVO)</option>
                            <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                        </select>
                    </div>

                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                    </div>

                    <div class="total-row">
                        <span>Ongkos Kirim</span>
                        <span id="displayOngkir">Rp 15.000</span>
                    </div>

                    <div class="total-row grand-total">
                        <span>Total Bayar</span>
                        <span id="displayTotal">Rp <?= number_format($grand_total + 15000, 0, ',', '.') ?></span>
                    </div>

                    <?php foreach ($item_list_hidden as $id_k): ?>
                        <input type="hidden" name="items[]" value="<?= $id_k ?>">
                    <?php endforeach; ?>

                    <input type="hidden" name="total_harga" id="inputTotal" value="<?= $grand_total + 15000 ?>">

                    <button type="submit" name="buat_pesanan" class="btn-confirm">Buat Pesanan</button>
                    <a href="keranjang.php" class="btn-back">Batalkan</a>
                </div>
            </div>

        </form>
    </div>

    <script>
        // Ambil subtotal dari PHP ke variabel JS
        const subtotalProduk = <?= $grand_total ?>;

        const selectPengiriman = document.getElementById('selectPengiriman');
        const displayOngkir = document.getElementById('displayOngkir');
        const displayTotal = document.getElementById('displayTotal');
        const inputTotal = document.getElementById('inputTotal');

        // Fungsi Update Harga
        function updatePrices() {
            // Ambil opsi yang dipilih
            const selectedOption = selectPengiriman.options[selectPengiriman.selectedIndex];

            // Ambil data-ongkir, jika tidak ada default 0
            const ongkir = parseInt(selectedOption.getAttribute('data-ongkir')) || 0;

            // Hitung Total Baru
            const grandTotal = subtotalProduk + ongkir;

            // Update Tampilan HTML (Format Rupiah)
            displayOngkir.innerText = "Rp " + ongkir.toLocaleString('id-ID');
            displayTotal.innerText = "Rp " + grandTotal.toLocaleString('id-ID');

            // Update Input Hidden (agar nilai yang benar terkirim ke database)
            inputTotal.value = grandTotal;
        }

        // Pasang Event Listener (Jalankan saat dropdown berubah)
        selectPengiriman.addEventListener('change', updatePrices);

        // Jalankan sekali saat halaman dimuat (untuk set harga awal)
        updatePrices();
    </script>

</body>

</html>