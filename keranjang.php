<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - Keranjang Belanja</title>
    <style>
        body { margin: 0; font-family: 'Arial', sans-serif; display: flex; color: #7a6e5d; background-color: #fff; }
        .sidebar { width: 220px; height: 100vh; position: fixed; left: 0; top: 0; padding: 40px 20px; border-right: 1px solid #eee; background: #fff; }
        .logo-circle { width: 80px; height: 80px; background: #fcfdec; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 50px; text-decoration: none; color: #000; font-weight: bold; font-size: 20px; }
        .nav-links { list-style: none; padding: 0; }
        .nav-links li { margin-bottom: 25px; font-size: 13px; text-transform: uppercase; }
        .nav-links a { text-decoration: none; color: #7a6e5d; }
        .main-content { margin-left: 260px; padding: 50px; width: calc(100% - 260px); }
        h1 { margin-bottom: 40px; font-weight: normal; letter-spacing: 2px; }
        .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .cart-table th { text-align: left; padding: 15px; border-bottom: 2px solid #fcfdec; text-transform: uppercase; font-size: 12px; }
        .cart-table td { padding: 20px 15px; border-bottom: 1px solid #eee; }
        .cart-item-info { display: flex; align-items: center; gap: 20px; }
        .cart-item-info img { width: 80px; aspect-ratio: 3/4; object-fit: cover; border-radius: 10px; }
        .btn-remove { color: #ff4d4d; cursor: pointer; border: none; background: none; font-size: 14px; }
        .cart-footer { display: flex; justify-content: flex-end; align-items: center; gap: 30px; }
        .total-price { font-size: 24px; font-weight: bold; }
        .btn-checkout { background: #7a6e5d; color: white; border: none; padding: 15px 40px; border-radius: 12px; cursor: pointer; font-weight: bold; text-transform: uppercase; }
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
        <h1>Shopping Cart</h1>
        <table class="cart-table">
            <thead><tr><th>Product</th><th>Price</th><th>Action</th></tr></thead>
            <tbody id="cartItems"></tbody>
        </table>
        <div class="cart-footer">
            <div class="total-price" id="cartTotal">Total: Rp. 0</div>
            <button class="btn-checkout" onclick="goToPayment()">Checkout Now</button>
        </div>
    </div>
    <script>
        function loadCart() {
            const cart = JSON.parse(localStorage.getItem('cartList')) || [];
            const container = document.getElementById('cartItems');
            let total = 0;
            container.innerHTML = "";
            if (cart.length === 0) {
                container.innerHTML = "<tr><td colspan='3'>Keranjangmu masih kosong.</td></tr>";
            } else {
                cart.forEach((item, index) => {
                    // Normalisasi tampilan harga (jika belum memakai titik)
                    let formattedPrice = parseInt(item.price.replace(/\./g, '')).toLocaleString('id-ID');
                    container.innerHTML += `<tr><td><div class="cart-item-info"><img src="${item.img}"><span style="font-weight:bold">${item.name}</span></div></td><td>Rp. ${formattedPrice}</td><td><button class="btn-remove" onclick="removeItem(${index})">Hapus</button></td></tr>`;
                    total += parseInt(item.price.replace(/\./g, ''));
                });
            }
            document.getElementById('cartTotal').innerText = "Total: Rp. " + total.toLocaleString('id-ID');
        }
        function removeItem(index) {
            let cart = JSON.parse(localStorage.getItem('cartList'));
            cart.splice(index, 1);
            localStorage.setItem('cartList', JSON.stringify(cart));
            loadCart();
        }
        function goToPayment() {
            const cart = JSON.parse(localStorage.getItem('cartList')) || [];
            if(cart.length > 0) {
                localStorage.setItem('checkoutMode', 'cart');
                // Berpindah ke halaman pembayaran.php
                window.location.href = "pembayaran.php";
            } else { 
                alert("Keranjang masih kosong!"); 
            }
        }
        window.onload = loadCart;
    </script>
</body>
</html>