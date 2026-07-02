<?php
// Memulai session PHP
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - Pembayaran</title>
    <style>
        body { margin: 0; font-family: 'Arial', sans-serif; display: flex; color: #7a6e5d; background-color: #fff; }
        .sidebar { width: 220px; height: 100vh; position: fixed; left: 0; top: 0; padding: 40px 20px; border-right: 1px solid #eee; background: #fff; z-index: 100; }
        .logo-circle { width: 80px; height: 80px; background: #fcfdec; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 50px; text-decoration: none; color: #000; font-weight: bold; font-size: 20px; }
        .nav-links { list-style: none; padding: 0; }
        .nav-links li { margin-bottom: 25px; font-size: 13px; text-transform: uppercase; }
        .nav-links a { text-decoration: none; color: #7a6e5d; }
        .main-content { margin-left: 260px; padding: 50px; width: calc(100% - 260px); }
        .payment-grid { display: flex; gap: 40px; }
        .address-section { flex: 1.2; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 15px; border-radius: 10px; border: 1px solid #ddd; background: #f9f9f9; outline: none; }
        .order-summary { flex: 1; background: #fcfdec; padding: 30px; border-radius: 20px; height: fit-content; }
        .order-summary h2 { font-size: 18px; margin-bottom: 20px; border-bottom: 1px solid #7a6e5d; padding-bottom: 10px; }
        .product-list-item { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px dashed #7a6e5d33; }
        .product-list-item img { width: 50px; aspect-ratio: 3/4; border-radius: 5px; object-fit: cover; }
        .total-section { border-top: 1px solid #7a6e5d; padding-top: 15px; margin-top: 20px; font-weight: bold; display: flex; justify-content: space-between; font-size: 18px; }
        .btn-pay { width: 100%; background: #7a6e5d; color: white; border: none; padding: 18px; border-radius: 12px; margin-top: 30px; cursor: pointer; font-weight: bold; text-transform: uppercase; }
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
        <h1>Checkout</h1>
        <div class="payment-grid">
            <div class="address-section">
                <div class="form-group"><label>Nama Penerima</label><input type="text" id="payName" readonly placeholder="Akan terisi otomatis..."></div>
                <div class="form-group"><label>Alamat Pengiriman</label><input type="text" id="payAddress" readonly placeholder="Akan terisi otomatis..."></div>
                <div class="form-group"><label>Nomor Telepon</label><input type="text" id="payTelp" readonly placeholder="Akan terisi otomatis..."></div>
                <div class="form-group"><label>Metode Pembayaran</label><select id="paymentMethod"><option value="cod">Cash on Delivery (COD)</option><option value="transfer">Transfer Bank</option></select></div>
            </div>
            <div class="order-summary">
                <h2>Ringkasan Pesanan</h2>
                <div id="itemList"></div>
                <div class="total-section"><span>Total Bayar</span><span id="finalTotal">Rp. 0</span></div>
                <button class="btn-pay" onclick="processPayment()">Konfirmasi Pembayaran</button>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() {
            // Mengambil profil data dari halaman account secara otomatis
            const user = JSON.parse(localStorage.getItem('userProfile'));
            if (user) {
                document.getElementById('payName').value = user.name || "";
                document.getElementById('payAddress').value = user.address || "";
                document.getElementById('payTelp').value = user.telp || "";
            }
            let items = [];
            if (localStorage.getItem('checkoutMode') === 'cart') {
                items = JSON.parse(localStorage.getItem('cartList')) || [];
            } else {
                const single = JSON.parse(localStorage.getItem('checkoutItem'));
                if (single) items.push(single);
            }
            const container = document.getElementById('itemList');
            let grandTotal = 0;
            items.forEach(item => {
                container.innerHTML += `<div class="product-list-item"><img src="${item.img}"><div><div style="font-weight:bold; font-size:14px;">${item.name}</div><div style="color:#888; font-size:12px;">Rp. ${item.price}</div></div></div>`;
                grandTotal += parseInt(item.price.replace(/\./g, ''));
            });
            document.getElementById('finalTotal').innerText = "Rp. " + grandTotal.toLocaleString('id-ID');
        };
        
        function processPayment() {
            const method = document.getElementById('paymentMethod').value;
            localStorage.removeItem('checkoutMode');
            // Alamat sukses dan bank dialihkan ke file .php
            if (method === "transfer") { window.location.href = "bank.php"; } 
            else { window.location.href = "sukses.php"; }
        }
    </script>
</body>
</html>