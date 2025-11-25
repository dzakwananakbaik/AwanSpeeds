<?php
session_start();
include 'db.php';

// Logic Filter PHP
$search = $_GET['search'] ?? "";
$kategori = $_GET['kategori'] ?? "";
$sort = $_GET['sort'] ?? "";

$kategori_list = [];
$kat_query = "SELECT DISTINCT kategori_p FROM produk WHERE kategori_p IS NOT NULL AND kategori_p != '' ORDER BY kategori_p ASC";
$kat_result = mysqli_query($conn, $kat_query);
if ($kat_result) {
  while ($row = mysqli_fetch_assoc($kat_result)) {
    $kategori_list[] = $row['kategori_p'];
  }
}

// QUERY UTAMA
$query = "SELECT p.id_p, p.nama_p, p.kategori_p, p.harga_p, p.foto_p, 
                 COALESCE(AVG(u.rating), 0) as rating_rata, 
                 COUNT(u.id_ulasan) as total_ulasan
          FROM produk p
          LEFT JOIN ulasan u ON p.id_p = u.id_produk";

$conditions = [];
$order_sql = "";

if (!empty($search)) {
  $search_term = "%" . mysqli_real_escape_string($conn, $search) . "%";
  $conditions[] = "p.nama_p LIKE '$search_term'";
}
if (!empty($kategori)) {
  $kategori_term = mysqli_real_escape_string($conn, $kategori);
  $conditions[] = "p.kategori_p = '$kategori_term'";
}

if (count($conditions) > 0) {
  $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " GROUP BY p.id_p";

switch ($sort) {
  case "terbaru":
    $order_sql = " ORDER BY p.id_p DESC";
    break;
  case "terlama":
    $order_sql = " ORDER BY p.id_p ASC";
    break;
  case "termurah":
    $order_sql = " ORDER BY p.harga_p ASC";
    break;
  case "termahal":
    $order_sql = " ORDER BY p.harga_p DESC";
    break;
  default:
    $order_sql = " ORDER BY p.id_p DESC";
}
$query .= $order_sql;
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AwanSpeeds Motorshop</title>
  <style>
    body {
      font-family: "Poppins", Arial, sans-serif;
      margin: 0;
      background: #f5f6fa;
      color: #222;
      scroll-behavior: smooth;
    }

    .container {
      max-width: 1100px;
      margin: 20px auto 40px;
      padding: 16px;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .shimmer {
      width: 100%;
      height: 220px;
      background: linear-gradient(120deg, #e8e8e8 0%, #f5f5f5 40%, #e8e8e8 80%);
      background-size: 200% 100%;
      animation: shimmer 1.5s infinite;
      border-radius: 16px;
      margin-bottom: 18px;
    }

    @keyframes shimmer {
      from {
        background-position: 200% 0;
      }

      to {
        background-position: -200% 0;
      }
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 22px;
    }

    .no-results {
      text-align: center;
      color: #777;
      font-size: 1.2em;
      grid-column: 1 / -1;
      margin-top: 40px;
    }

    /* CARD */
    .card {
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(10px);
      border-radius: 18px;
      border: 1px solid rgba(255, 255, 255, 0.35);
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
      overflow: hidden;
      transition: 0.35s ease;
      opacity: 0;
      animation: fadeInUp .6s forwards ease-out;
      display: flex;
      flex-direction: column;
      height: 100%;
      cursor: pointer;
    }

    .card:hover {
      transform: translateY(-12px) scale(1.03);
      box-shadow: 0 18px 32px rgba(230, 57, 70, 0.35);
      border-color: rgba(230, 57, 70, 0.5);
    }

    .card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
      transition: .35s;
      border-bottom: 1px solid #eee;
    }

    .card:hover img {
      transform: scale(1.08);
      filter: brightness(1.12);
    }

    .card-content {
      padding: 14px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .card-content p {
      display: inline-block;
      align-self: flex-start;
      background: rgba(230, 57, 70, 0.12);
      padding: 4px 10px;
      border-radius: 8px;
      font-size: 12px;
      color: #e63946;
      margin-bottom: 8px;
    }

    h3 {
      margin: 0 0 8px 0;
      font-size: 17px;
      font-weight: 600;
    }

    .price {
      color: #e63946;
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .rating-stars {
      font-size: 14px;
      color: #333;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 5px;
      font-weight: 500;
    }

    .star-icon {
      color: #ffc107;
      font-size: 16px;
    }

    .actions {
      display: flex;
      justify-content: space-between;
      gap: 8px;
      margin-top: auto;
    }

    .btn {
      padding: 10px 12px;
      background: #f2f2f2;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.25s;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
      font-size: 13px;
    }

    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.25);
    }

    .btn.primary {
      background: linear-gradient(135deg, #e63946, #ff4656);
      color: white;
      box-shadow: 0 4px 12px rgba(230, 57, 70, 0.45);
      flex-grow: 1;
    }

    .btn.primary:hover {
      transform: translateY(-3px) scale(1.04);
      background: linear-gradient(135deg, #ff2f3e, #ff6070);
      box-shadow: 0 9px 22px rgba(230, 57, 70, 0.55);
    }

    footer {
      text-align: center;
      margin-top: 40px;
      padding: 18px;
      font-size: 14px;
      color: #666;
    }

    .filter-bar {
      background: #ffffff;
      padding: 20px;
      border-radius: 18px;
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
      display: flex;
      gap: 15px;
      margin-bottom: 30px;
    }

    .filter-bar form {
      display: flex;
      width: 100%;
      gap: 15px;
    }

    .filter-bar input,
    .filter-bar select {
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 10px;
      font-size: 15px;
      font-family: "Poppins", Arial, sans-serif;
    }

    .filter-bar input[type="text"] {
      flex-grow: 1;
    }

    .filter-bar select {
      min-width: 180px;
    }
  </style>
</head>

<body>

  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="filter-bar">
      <form method="GET" action="beranda.php">
        <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>"
          onchange="this.form.submit()">
        <select name="kategori" onchange="this.form.submit()">
          <option value="">Semua Kategori</option>
          <?php foreach ($kategori_list as $kat) {
            $selected = ($kategori == $kat) ? "selected" : "";
            echo "<option value=\"" . htmlspecialchars($kat) . "\" $selected>" . htmlspecialchars($kat) . "</option>";
          } ?>
        </select>
        <select name="sort" onchange="this.form.submit()">
          <option value="">Urutkan</option>
          <option value="terbaru" <?= $sort == "terbaru" ? "selected" : "" ?>>Terbaru</option>
          <option value="terlama" <?= $sort == "terlama" ? "selected" : "" ?>>Terlama</option>
          <option value="termurah" <?= $sort == "termurah" ? "selected" : "" ?>>Harga Termurah</option>
          <option value="termahal" <?= $sort == "termahal" ? "selected" : "" ?>>Harga Termahal</option>
        </select>
      </form>
    </div>

    <div id="loadingShimmer">
      <div class="shimmer"></div>
      <div class="shimmer"></div>
      <div class="shimmer"></div>
    </div>
    <div id="products" class="product-grid"></div>
  </div>

  <footer>&copy; 2035 AwanSpeeds Motorshop. All rights reserved.</footer>

  <script>
    const products = [
      <?php
      $result = mysqli_query($conn, $query);
      $product_array = [];
      if ($result && mysqli_num_rows($result) > 0) {
        while ($p = mysqli_fetch_assoc($result)) {
          $rating_val = number_format($p['rating_rata'], 1);
          $total_u = $p['total_ulasan'];
          if ($total_u > 0) {
            $stars_html = "<span class='star-icon'>★</span> " . $rating_val;
          } else {
            $stars_html = "<span style='color:#ccc; font-size:12px;'>Belum ada ulasan</span>";
          }
          $product_array[] = "{ 
              id: " . $p['id_p'] . ", 
              title: '" . addslashes($p['nama_p']) . "', 
              category: '" . addslashes($p['kategori_p']) . "', 
              price: " . $p['harga_p'] . ", 
              img: '" . addslashes($p['foto_p']) . "',
              rating_html: '" . addslashes($stars_html) . "' 
          }";
        }
        echo implode(",\n", $product_array);
      }
      ?>
    ];

    const productsEl = document.getElementById("products");

    setTimeout(() => {
      document.getElementById("loadingShimmer").style.display = "none";
      renderProducts();
    }, 600);

    function renderProducts() {
      productsEl.innerHTML = "";
      if (products.length === 0) {
        productsEl.innerHTML = `<div class='no-results'><h3>Maaf, produk tidak ditemukan.</h3></div>`;
        return;
      }
      products.forEach((p, i) => {
        const card = document.createElement("div");
        card.className = "card";
        card.style.animationDelay = (i * 0.08) + "s";

        card.onclick = function () {
          window.location.href = 'detail_produk.php?id=' + p.id;
        };

        card.innerHTML = `
          <img src="${p.img}" alt="${p.title}">
          <div class="card-content">
            <p>${p.category}</p>
            <h3>${p.title}</h3>
            <div class="price">Rp ${p.price.toLocaleString()}</div>
            
            <div class="rating-stars">${p.rating_html}</div>

            <div class="actions">
              <button class="btn" onclick="event.stopPropagation(); location.href='detail_produk.php?id=${p.id}'">Lihat</button>
              <button class="btn primary" onclick="event.stopPropagation(); addToCart(${p.id})">Masukkan Keranjang</button>
            </div>
          </div>
        `;
        productsEl.appendChild(card);
      });
    }

    // UPDATE: Hapus alert notifikasi
    function addToCart(id) {
      fetch('tambah_keranjang.php?id=' + id)
        .then(response => response.json())
        .then(data => {
          if (data.status === 'login_required') {
            alert(data.message);
            window.location.href = 'login.php';
          } else if (data.status === 'success') {
            // Update angka di navbar tanpa alert pop-up
            const badge = document.getElementById('cart-count');
            if (badge) {
              badge.innerText = data.new_total;
              badge.style.transform = "scale(1.5)"; // Animasi kecil
              setTimeout(() => badge.style.transform = "scale(1)", 200);
            }
            // Baris alert("✅ ...") SUDAH DIHAPUS
          } else {
            alert("❌ " + data.message);
          }
        })
        .catch(error => console.error('Error:', error));
    }
  </script>
</body>

</html>