<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$query = "SELECT k.id_keranjang, k.qty, p.nama_p, p.harga_p, p.foto_p 
          FROM keranjang k 
          JOIN produk p ON k.id_produk = p.id_p 
          WHERE k.username = '$username'";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | AwanSpeeds</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn-back-arrow {
            background: white;
            color: #333;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .btn-back-arrow:hover {
            background: #e63946;
            color: white;
            transform: translateX(-5px);
        }

        h2 {
            color: #e63946;
            margin: 0;
            border-bottom: 2px solid #e63946;
            display: inline-block;
            padding-bottom: 5px;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .cart-table th,
        .cart-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .cart-table th {
            background: #111;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        /* CSS UNTUK QUANTITY CONTROL */
        .qty-box {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: fit-content;
        }

        .qty-btn {
            background: #f1f1f1;
            border: none;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: 0.2s;
        }

        .qty-btn:hover {
            background: #e63946;
            color: white;
        }

        .qty-val {
            width: 40px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
        }

        .btn-delete {
            background: #e63946;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #c72b38;
        }

        .total-section {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            position: sticky;
            bottom: 0;
        }

        .total-text {
            font-size: 18px;
            font-weight: bold;
        }

        .total-price {
            color: #e63946;
            font-size: 24px;
        }

        .btn-checkout {
            background: #e63946;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            font-size: 16px;
        }

        .btn-checkout:hover {
            background: #c72b38;
            transform: translateY(-2px);
        }

        .btn-checkout:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .empty-cart {
            text-align: center;
            padding: 50px;
            color: #777;
        }

        .btn-back {
            background: #555;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #e63946;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <a href="beranda.php" class="btn-back-arrow" title="Kembali ke Beranda">&#8592;</a>
            <h2>🛒 Keranjang Belanja</h2>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <form action="checkout.php" method="POST" id="cartForm">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th width="50"><input type="checkbox" id="checkAll" checked></th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)):
                            $id_k = $row['id_keranjang'];
                            $harga = $row['harga_p'];
                            $qty = $row['qty'];
                            $subtotal = $harga * $qty;
                            ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_items[]" value="<?= $id_k ?>" class="item-checkbox"
                                        id="checkbox-<?= $id_k ?>" data-price="<?= $harga ?>" data-subtotal="<?= $subtotal ?>"
                                        checked>
                                </td>
                                <td>
                                    <div class="cart-item">
                                        <img src="<?= $row['foto_p'] ?>" alt="Produk">
                                        <strong><?= $row['nama_p'] ?></strong>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($harga, 0, ',', '.') ?></td>

                                <td>
                                    <div class="qty-box">
                                        <button type="button" class="qty-btn"
                                            onclick="updateQty(<?= $id_k ?>, 'decrease')">-</button>
                                        <div class="qty-val" id="qty-display-<?= $id_k ?>"><?= $qty ?></div>
                                        <button type="button" class="qty-btn"
                                            onclick="updateQty(<?= $id_k ?>, 'increase')">+</button>
                                    </div>
                                </td>

                                <td style="color: #e63946; font-weight: bold;" id="subtotal-display-<?= $id_k ?>">
                                    Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                </td>

                                <td>
                                    <a href="hapus_keranjang.php?id=<?= $id_k ?>" class="btn-delete">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="total-section">
                    <div class="total-text">Total Dipilih: <span class="total-price" id="displayTotal">Rp 0</span></div>
                    <button type="submit" class="btn-checkout" id="btnCheckout">Checkout Sekarang ➡️</button>
                </div>
            </form>
        <?php else: ?>
            <div class="empty-cart">
                <h3>Keranjang kosong.</h3>
                <a href="beranda.php" class="btn-back">Belanja Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            calculateTotal(); // Hitung saat load

            const checkAll = document.getElementById('checkAll');
            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    document.querySelectorAll('.item-checkbox').forEach(cb => {
                        cb.checked = this.checked;
                    });
                    calculateTotal();
                });
            }

            document.querySelectorAll('.item-checkbox').forEach(cb => {
                cb.addEventListener('change', calculateTotal);
            });
        });

        function updateQty(id, action) {
            fetch('update_keranjang.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${id}&action=${action}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const qtyDisplay = document.getElementById(`qty-display-${id}`);
                        qtyDisplay.innerText = data.new_qty;

                        const checkbox = document.getElementById(`checkbox-${id}`);
                        const price = parseInt(checkbox.getAttribute('data-price'));
                        const newSubtotal = price * data.new_qty;

                        checkbox.setAttribute('data-subtotal', newSubtotal);

                        const subtotalDisplay = document.getElementById(`subtotal-display-${id}`);
                        subtotalDisplay.innerText = "Rp " + newSubtotal.toLocaleString('id-ID');

                        calculateTotal();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function calculateTotal() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const displayTotal = document.getElementById('displayTotal');
            const btnCheckout = document.getElementById('btnCheckout');
            const checkAll = document.getElementById('checkAll');

            let total = 0;
            let checkedCount = 0;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseInt(cb.getAttribute('data-subtotal'));
                    checkedCount++;
                }
            });

            if (checkboxes.length > 0 && checkedCount === checkboxes.length) {
                checkAll.checked = true;
            } else {
                checkAll.checked = false;
            }

            displayTotal.innerText = "Rp " + total.toLocaleString('id-ID');

            if (checkedCount === 0) {
                btnCheckout.disabled = true;
                btnCheckout.innerText = "Pilih Barang Dulu";
            } else {
                btnCheckout.disabled = false;
                btnCheckout.innerText = `Checkout (${checkedCount}) Barang ➡️`;
            }
        }
    </script>

</body>

</html>