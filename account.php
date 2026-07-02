<?php
// Memulai session untuk sinkronisasi login user
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zet - Account</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            display: flex;
            height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            padding: 40px 20px;
            border-right: 1px solid #eee;
            background-color: #fff;
        }

        .logo-circle {
            width: 100px;
            height: 100px;
            background-color: #fcfdec;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 60px;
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
        }

        .nav-links li {
            margin-bottom: 30px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-links a {
            text-decoration: none;
            color: #7a6e5d;
            transition: 0.3s;
        }

        .active-link {
            border-bottom: 2px solid #7a6e5d;
            padding-bottom: 5px;
        }

        /* AREA ACCOUNT */
        .account-container {
            flex: 1;
            background-color: #a38a78;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 50px;
            color: white;
        }

        .greeting {
            font-size: 48px;
            margin-bottom: 50px;
            font-weight: normal;
        }

        .form-group {
            display: flex;
            align-items: center;
            width: 80%;
            max-width: 600px;
            margin-bottom: 25px;
        }

        .form-group label {
            width: 120px;
            font-size: 20px;
        }

        .form-group input {
            flex: 1;
            padding: 15px 25px;
            border-radius: 20px;
            border: none;
            background-color: #f5f5f5;
            font-size: 16px;
            outline: none;
            color: #333;
        }

        .btn-save {
            margin-top: 30px;
            padding: 10px 40px;
            background-color: #fff;
            color: #a38a78;
            border: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-save:hover {
            background-color: #eee;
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
            <li><a href="account.php" class="active-link">ACCOUNT</a></li>
            <li><a href="about.php">ABOUT</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>
    </div>

    <form class="account-container" action="update_account.php" method="POST">
        <h1 class="greeting" id="displayGreeting">Hello!</h1>

        <div class="form-group">
            <label>Name</label>
            <input type="text" id="nameInput" name="nama" placeholder="Masukkan nama...">
        </div>
        <div class="form-group">
            <label>Telp</label>
            <input type="text" id="telp" name="telp" placeholder="Masukkan nomor telepon...">
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" id="address" name="alamat" placeholder="Masukkan alamat lengkap...">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email...">
        </div>

        <button type="button" class="btn-save" onclick="saveData()">Save</button>
    </form>

    <script>
        function saveData() {
            const nameValue = document.getElementById('nameInput').value;
            const userData = {
                name: nameValue,
                telp: document.getElementById('telp').value,
                address: document.getElementById('address').value,
                email: document.getElementById('email').value
            };

            localStorage.setItem('userProfile', JSON.stringify(userData));
            
            // Update teks Hello langsung setelah klik save
            if(nameValue) {
                document.getElementById('displayGreeting').innerText = "Hello " + nameValue + "!";
            }
            
            alert('Data berhasil disimpan secara lokal!');
        }

        // Jalankan ini saat halaman dibuka kembali
        window.onload = function() {
            const savedData = localStorage.getItem('userProfile');
            if (savedData) {
                const data = JSON.parse(savedData);
                document.getElementById('nameInput').value = data.name || '';
                document.getElementById('telp').value = data.telp || '';
                document.getElementById('address').value = data.address || '';
                document.getElementById('email').value = data.email || '';
                
                // Jika ada nama tersimpan, tampilkan Hello [Nama]
                if(data.name) {
                    document.getElementById('displayGreeting').innerText = "Hello " + data.name + "!";
                }
            }
        };
    </script>
</body>
</html>