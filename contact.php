<?php
// Memulai session PHP
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zet - Contact Us</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            display: flex;
            height: 100vh;
            overflow: hidden; /* Mencegah scroll di halaman kontak agar rapi */
        }

        /* Sidebar Kiri - Sama dengan Home */
        .sidebar {
            width: 200px;
            height: 100vh;
            padding: 40px 20px;
            border-right: 1px solid #eee;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        /* Logo bisa diklik ke Home */
        .logo {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-bottom: 60px;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .nav-links {
            list-style: none;
            padding: 0;
        }

        .nav-links li {
            margin-bottom: 25px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            color: #7a6e5d;
            transition: 0.3s;
        }

        .nav-links li:hover {
            font-weight: bold;
        }

        /* Konten Utama (Coklat) */
        .contact-container {
            flex-grow: 1;
            background-color: #9a8673; /* Warna coklat sesuai gambar */
            color: white;
            padding: 80px 60px;
            display: flex;
            flex-direction: column;
        }

        h1 {
            font-size: 48px;
            font-weight: normal;
            margin-bottom: 60px;
        }

        /* Layout Detail Kontak */
        .contact-info {
            display: grid;
            grid-template-columns: 150px auto; /* Kolom label dan kolom isi */
            gap: 30px 20px;
            font-size: 18px;
        }

        .label {
            font-weight: normal;
        }

        .value {
            font-weight: lighter;
        }

        /* Garis bawah di menu aktif (Contact) */
        .active-link {
            border-bottom: 1px solid #7a6e5d;
            display: inline-block;
        }

        /* Link bersih tanpa garis bawah biru default */
        a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="home.php" class="logo">Z E T</a>
        
        <ul class="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="account.php">Account</a></li>
            <li><a href="about.php">About</a></li>
            <li class="active-link"><a href="contact.php">Contact</a></li>
        </ul>
    </div>

    <div class="contact-container">
        <h1>Contact Us</h1>
        
        <div class="contact-info">
            <div class="label">Instagram</div>
            <div class="value">zet.deluxe</div>

            <div class="label">Whatsup</div>
            <div class="value">0897-3717-521</div>

            <div class="label">Address</div>
            <div class="value">Jalan Suka Maju, Pekanbaru, Riau</div>

            <div class="label">Email</div>
            <div class="value">fathiyahhananbila@gmail.com</div>
        </div>
    </div>

</body>
</html>