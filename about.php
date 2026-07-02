<?php
// Memulai session PHP
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zet - About Us</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            display: flex;
            height: 100vh;
            overflow: hidden; /* Biar sidebar gak ikut scroll */
        }

        /* SIDEBAR PUTIH (Kiri) */
        .sidebar {
            width: 240px;
            background-color: #fff;
            padding: 50px 30px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #f0f0f0;
        }

        .logo-circle {
            width: 100px;
            height: 100px;
            background-color: #fcfdec; /* Kuning pucat logo */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 80px;
            text-decoration: none;
        }

        .logo-text {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #000;
        }

        .nav-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-links li {
            margin-bottom: 35px;
        }

        .nav-links a {
            text-decoration: none;
            color: #8c7f6d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s;
        }

        .active-link {
            border-bottom: 1.5px solid #8c7f6d;
            padding-bottom: 5px;
        }

        /* AREA KONTEN COKLAT (Kanan) */
        .main-content {
            flex: 1;
            background-color: #a38a78; /* Coklat sesuai gambar */
            color: #fff;
            overflow-y: auto; /* Bisa scroll kalau teks panjang */
            display: flex;
            flex-direction: column;
        }

        .text-container {
            padding: 80px 60px 40px 60px;
        }

        .main-title {
            font-size: 80px;
            font-weight: bold;
            letter-spacing: 15px;
            margin: 0;
        }

        .sub-title {
            font-size: 24px;
            font-style: italic;
            margin-bottom: 60px;
            opacity: 0.9;
        }

        .description {
            max-width: 700px;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 30px;
            text-align: justify;
        }

        /* GAMBAR DI BAWAH (Memenuhi Lebar) */
        .image-box {
            width: 100%;
            margin-top: auto; /* Nempel ke bawah */
        }

        .about-img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="home.php" class="logo-circle">
            <span class="logo-text">ZET</span>
        </a>
        <ul class="nav-links">
            <li><a href="home.php">HOME</a></li>
            <li><a href="account.php">ACCOUNT</a></li>
            <li><a href="about.php" class="active-link">ABOUT</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="text-container">
            <h1 class="main-title">ZET</h1>
            <div class="sub-title">Essential Elegance</div>

            <p class="description">
                Kami percaya bahwa keanggunan tidak selalu harus hadir dalam bentuk yang sepenuhnya minimalis, melainkan melalui keseimbangan antara kesederhanaan, detail, dan karakter. Brand ini menghadirkan koleksi fashion dengan pendekatan clean dan elegan, dipadukan dengan sentuhan desain yang memberi ruang untuk ekspresi.
            </p>
            <p class="description">
                Setiap koleksi dirancang dengan perhatian pada siluet, kenyamanan, dan kualitas bahan, sehingga menghasilkan tampilan yang rapi, modern, dan tetap relevan dalam berbagai suasana. Kami mengolah warna-warna lembut dan detail yang terarah, tanpa membatasi diri pada satu gaya tertentu.
            </p>
            <p class="description" style="margin-top: 40px; font-style: italic;">
                Melalui setiap desain, kami ingin menghadirkan fashion yang terasa ringan, berkelas, dan tetap memiliki karakter.
            </p>
        </div>

        <div class="image-box">
            <img src="bggg.jpg.png" class="about-img" alt="Zet Aesthetic">
        </div>
    </div>

</body>
</html>