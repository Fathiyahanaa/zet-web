<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zet - Payment Success</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background-color: #fff;
            color: #7a6e5d;
            text-align: center;
        }

        /* Bagian Atas: Payment Success */
        .success-header {
            padding: 40px 20px;
            position: relative;
        }

        .back-arrow {
            position: absolute;
            left: 50px;
            top: 40px;
            font-size: 32px;
            text-decoration: none;
            color: #333;
            cursor: pointer;
        }

        h1 {
            font-size: 42px;
            font-weight: normal;
            margin-bottom: 50px;
        }

        .thank-you {
            margin-bottom: 40px;
        }

        .thank-you h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .thank-you p {
            font-size: 16px;
            color: #555;
        }

        /* Ikon Centang */
        .check-container {
            margin: 60px 0;
        }

        .check-circle {
            width: 120px;
            height: 120px;
            border: 4px solid #000;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #000;
        }

        /* Pemisah "Something new is coming soon" */
        .divider-text {
            font-style: italic;
            font-size: 14px;
            margin: 40px 0 0 0;
            position: relative;
            color: #999;
        }

        .divider-text::after {
            content: "";
            display: block;
            width: 100%;
            height: 1px;
            background-color: #eee;
            margin-top: 10px;
        }

        /* Bagian Coming Soon (Bisa diklik balik ke Home) */
        .coming-soon-banner {
            width: 100%;
            height: 400px;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url("bggg.jpg.png") no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 64px;
            cursor: pointer;
            transition: 0.4s;
            text-decoration: none;
        }

        .coming-soon-banner:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="success-header">
        <a href="pembayaran.php" class="back-arrow">←</a>
        <h1>Payment Success</h1>
    </div>

    <div class="thank-you">
        <h2>Thank You for ur order</h2>
        <p>Pesanan anda akan segera dikirim</p>
    </div>

    <div class="check-container">
        <div class="check-circle">✔</div>
    </div>

    <p class="divider-text">Something new is coming soon</p>

    <a href="home.php" class="coming-soon-banner">
        Coming Soon
    </a>

    <script>
        // Otomatis dijalankan saat halaman sukses terbuka
        window.onload = function() {
            // Bersihkan data checkout tunggal maupun list keranjang belanjaan karena transaksi sudah selesai
            localStorage.removeItem('checkoutItem');
            localStorage.removeItem('checkoutMode');
            localStorage.removeItem('cartList');
        };
    </script>

</body>
</html>