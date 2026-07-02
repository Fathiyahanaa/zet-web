<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php'; // Pastikan file koneksi.php ada di folder yang sama
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - Kategori Men</title>
    <style>
        /* CSS tetap sama */
        body { margin: 0; font-family: Arial, sans-serif; display: flex; color: #7a6e5d; background-color: #fff; }
        .sidebar { width: 220px; height: 100vh; position: fixed; left: 0; top: 0; padding: 40px 20px; border-right: 1px solid #eee; background: #fff; z-index: 100; }
        .logo-circle { width: 80px; height: 80px; background: #fcfdec; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 50px; text-decoration: none; color: #000; font-weight: bold; font-size: 20px; letter-spacing: 2px; }
        .nav-links { list-style: none; padding: 0; }
        .nav-links li { margin-bottom: 25px; font-size: 13px; text-transform: uppercase; }
        .nav-links a { text-decoration: none; color: #7a6e5d; }
        .main-content { margin-left: 260px; padding: 20px 40px; width: calc(100% - 260px); box-sizing: border-box; }
        .top-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .search-bar { width: 85%; padding: 12px; border: 1px solid #7a6e5d; border-radius: 10px; outline: none; background: #f9f9f9; }
        .category-buttons { display: flex; gap: 15px; margin-bottom: 35px; }
        .btn-cat { flex: 1; padding: 14px; border: none; background: #7a6e5d; color: #fff; border-radius: 8px; cursor: pointer; font-weight: bold; text-transform: uppercase; text-decoration: none; text-align: center; }
        .btn-cat.active { background: #5c5244; box-shadow: inset 0 0 5px rgba(0,0,0,0.2); }
        .section-title { font-size: 18px; font-weight: bold; margin-bottom: 25px; text-align: left; }
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .product-item { text-decoration: none; color: inherit; display: block; }
        .product-card { transition: 0.3s; }
        .product-card:hover { transform: translateY(-8px); }
        .product-img { width: 100%; aspect-ratio: 3/4; border-radius: 15px; object-fit: cover; background: #f0f0f0; margin-bottom: 15px; }
        .product-name { font-size: 16px; font-weight: bold; margin-bottom: 5px; text-align: left; }
        .product-price { font-size: 14px; color: #888; text-align: left; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="home.php" class="logo-circle">ZET</a>
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="account.php">Account</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-header">
            <input type="text" id="searchInput" class="search-bar" placeholder="Cari produk pria..." onkeyup="searchProduct()">
            <a href="keranjang.php" style="font-size: 26px; text-decoration: none;">🛒</a>
        </div>

        <div class="category-buttons">
            <a href="men.php" class="btn-cat active">Men</a>
            <a href="women.php" class="btn-cat">Women</a>
        </div>

        <div class="section-title">Kategori Men</div>
        
        <div class="product-grid" id="productGrid">
            <?php 
            // Mengambil data barang yang kategorinya 'MEN' dari database
            $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE kategori = 'MEN'");
            while($d = mysqli_fetch_array($query)) { 
            ?>
            <a href="detail.php?id=<?= $d['id']; ?>" class="product-item">
                <div class="product-card">
                    <img src="<?= $d['foto']; ?>" class="product-img">
                    <div class="product-name"><?= $d['nama_barang']; ?></div>
                    <div class="product-price">Rp <?= number_format($d['harga'], 0, ',', '.'); ?></div>
                </div>
            </a>
            <?php } ?>
        </div>
    </div>

    <script>
        function searchProduct() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let items = document.getElementsByClassName('product-item');
            for (let i = 0; i < items.length; i++) {
                let name = items[i].querySelector('.product-name').innerText.toLowerCase();
                items[i].style.display = name.includes(input) ? "block" : "none";
            }
        }
    </script>
</body>
</html>