<?php
// 1. Ambil ID produk dari URL (misal: detail.php?id=alea)
// Jika tidak ada parameter id di URL, otomatis menampilkan 'alea'
$id_produk = isset($_GET['id']) ? strtolower($_GET['id']) : 'alea';

// 2. Kumpulan data produk kamu (pengganti 8 file HTML terpisah)
$daftar_produk = [
    'alea' => [
        'nama' => 'Alea Scraf',
        'harga' => 'Rp. 75.000',
        'harga_raw' => '75.000',
        'gambar' => 'Alea.jpg.png',
        'deskripsi' => 'Sentuhan lembut dan desain yang elegan untuk melengkapi hari-harimu. Dibuat dengan bahan premium pilihan yang nyaman dipakai sepanjang hari.'
    ],
    'sauna' => [
        'nama' => 'Sauna Set',
        'harga' => 'Rp. 305.000',
        'harga_raw' => '305.000',
        'gambar' => 'Sauna.jpg.png',
        'deskripsi' => 'Desain minimalis dengan bahan premium yang memberikan kesan anggun dan nyaman.'
    ],
    'sella' => [
        'nama' => 'Sella Set',
        'harga' => 'Rp. 375.000',
        'harga_raw' => '375.000',
        'gambar' => 'SelaSet.jpg.jpeg',
        'deskripsi' => 'Setelan eksklusif dengan kenyamanan maksimal untuk penampilan elegan setiap hari.'
    ],
    'hava' => [
        'nama' => 'Hava Vest',
        'harga' => 'Rp. 250.000',
        'harga_raw' => '250.000',
        'gambar' => 'Hava.jpg.png',
        'deskripsi' => 'Vest stylish yang mudah dipadupadankan untuk berbagai gaya fashion harianmu.'
    ],
    'kana' => [
        'nama' => 'Kana Blazer',
        'harga' => 'Rp. 490.000',
        'harga_raw' => '490.000',
        'gambar' => 'Kana Blazer.jpg.jpeg',
        'deskripsi' => 'Blazer pria premium dengan desain timeless yang wajib ada di lemari pakaianmu.'
    ],
    'gala' => [
        'nama' => 'Gala',
        'harga' => 'Rp. 290.000',
        'harga_raw' => '290.000',
        'gambar' => 'gala.jpg.png',
        'deskripsi' => 'Pakaian pria dengan potongan modern dan bahan yang sangat nyaman digunakan untuk acara formal maupun casual.'
    ],
    'sena' => [
        'nama' => 'Sena',
        'harga' => 'Rp. 375.000',
        'harga_raw' => '375.000',
        'gambar' => 'sena.jpg.png',
        'deskripsi' => 'Tampilan maskulin yang elegan dengan material bahan premium berkualitas tinggi.'
    ],
    'kala' => [
        'nama' => 'Kala',
        'harga' => 'Rp. 290.000',
        'harga_raw' => '290.000',
        'gambar' => 'kala.jpg.png',
        'deskripsi' => 'Pakaian pria dengan sentuhan kasual namun tetap memberikan kesan berkelas.'
    ],
    'zafa' => [
        'nama' => 'Zafa',
        'harga' => 'Rp. 375.000',
        'harga_raw' => '375.000',
        'gambar' => 'zafa.jpg.png',
        'deskripsi' => 'Desain minimalis yang menonjolkan karakter maskulin yang kuat dan elegan.'
    ],
    'zafi' => [
        'nama' => 'Zafi',
        'harga' => 'Rp. 305.000',
        'harga_raw' => '305.000',
        'gambar' => 'zafi.jpg.png',
        'deskripsi' => 'Elegansi dalam kesederhanaan. Koleksi premium Zet untuk pria yang mengutamakan kualitas.'
    ]
];

// 3. Validasi apakah produk ada di daftar
if (array_key_exists($id_produk, $daftar_produk)) {
    $produk = $daftar_produk[$id_produk];
} else {
    // Jika ID ngawur, arahkan kembali ke halaman utama
    header("Location: home.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - <?php echo $produk['nama']; ?></title>
    <style>
        body { margin: 0; font-family: 'Arial', sans-serif; background-color: #fff; color: #7a6e5d; }
        
        /* HEADER / NAVIGASI ATAS */
        .header { display: flex; align-items: center; padding: 30px 50px; position: fixed; width: 100%; background: white; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.05); box-sizing: border-box; }
        .back-arrow { font-size: 28px; text-decoration: none; color: #7a6e5d; margin-right: 20px; cursor: pointer; }
        .logo { font-size: 24px; font-weight: bold; letter-spacing: 5px; text-decoration: none; color: #000; }

        /* KONTEN DETAIL */
        .content { display: flex; padding: 150px 10% 50px 10%; gap: 60px; align-items: center; }
        
        .image-section { flex: 1.2; }
        .main-img { width: 100%; border-radius: 20px; object-fit: cover; aspect-ratio: 3/4; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }

        .info-section { flex: 1; padding: 20px; }
        .brand-name { font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; opacity: 0.7; }
        .product-title { font-size: 42px; margin: 0 0 15px 0; font-weight: normal; color: #333; }
        .price { font-size: 26px; margin-bottom: 30px; font-weight: bold; }
        .desc { line-height: 1.8; margin-bottom: 40px; color: #888; font-size: 16px; }

        /* TOMBOL */
        .button-group { display: flex; gap: 20px; }
        .btn-order { background: #7a6e5d; color: #fff; border: none; padding: 18px 45px; border-radius: 12px; font-size: 16px; cursor: pointer; flex: 3; text-transform: uppercase; font-weight: bold; transition: 0.3s; }
        .btn-order:hover { background: #5a5145; }
        .btn-cart { background: #fcfdec; border: 1px solid #7a6e5d; padding: 15px; border-radius: 12px; cursor: pointer; flex: 1; font-size: 24px; display: flex; align-items: center; justify-content: center; }

        /* ICON KERANJANG POJOK */
        .cart-fixed { position: fixed; top: 35px; right: 50px; font-size: 28px; text-decoration: none; cursor: pointer; }
    </style>
</head>
<body>

    <div class="header">
        <!-- PANAH BALIK KE HOME -->
        <a href="home.php" class="back-arrow">←</a>
        <a href="home.php" class="logo">ZET</a>
        <!-- ICON KERANJANG KE HALAMAN KERANJANG -->
        <a href="keranjang.php" class="cart-fixed">🛒</a>
    </div>

    <div class="content">
        <div class="image-section">
            <!-- Gambar Otomatis -->
            <img src="<?php echo $produk['gambar']; ?>" class="main-img" alt="<?php echo $produk['nama']; ?>">
        </div>

        <div class="info-section">
            <div class="brand-name">Zet Collection</div>
            <!-- Nama Otomatis -->
            <h1 class="product-title"><?php echo $produk['nama']; ?></h1>
            <!-- Harga Otomatis -->
            <div class="price"><?php echo $produk['harga']; ?></div>
            
            <!-- Deskripsi Otomatis -->
            <p class="desc">
                <?php echo $produk['deskripsi']; ?>
            </p>

            <div class="button-group">
                <!-- ORDER SEKARANG KE PEMBAYARAN -->
                <button class="btn-order" onclick="orderNow()">Order Now</button>
                <!-- ICON KERANJANG UNTUK ADD TO CART -->
                <button class="btn-cart" onclick="addToCart()">🛒</button>
            </div>
        </div>
    </div>

    <script>
        // Data Produk Otomatis digenerate oleh PHP sesuai yang diklik
        const item = { 
            name: "<?php echo $produk['nama']; ?>", 
            price: "<?php echo $produk['harga_raw']; ?>", 
            img: "<?php echo $produk['gambar']; ?>" 
        };

        // Fungsi supaya pas diklik Order Now, datanya kebawa ke Pembayaran
        function orderNow() {
            localStorage.setItem('checkoutItem', JSON.stringify(item));
            window.location.href = "pembayaran.html";
        }

        // Fungsi supaya pas diklik Keranjang, masuk ke list Keranjang
        function addToCart() {
            let cart = JSON.parse(localStorage.getItem('cartList')) || [];
            cart.push(item);
            localStorage.setItem('cartList', JSON.stringify(cart));
            alert("Berhasil masuk keranjang!");
            //window.location.href = "keranjang.html";
        }
    </script>
</body>
</html>