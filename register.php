<?php
include 'koneksi.php';
$notif = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    
    // Enkripsi password agar aman di database
    $password_acak = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah username sudah pernah terdaftar
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        $notif = "<div style='color: red; margin-bottom: 15px;'>Username sudah digunakan!</div>";
    } else {
        // Simpan ke database
        $input = mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('$username', '$password_acak')");
        if ($input) {
            $notif = "<div style='color: green; margin-bottom: 15px;'>Registrasi Berhasil! Silakan <a href='index.php'>Login</a>.</div>";
        } else {
            $notif = "<div style='color: red; margin-bottom: 15px;'>Gagal mendaftar, coba lagi.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - Register</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #fff; color: #7a6e5d; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .auth-box { border: 1px solid #eee; padding: 40px; border-radius: 20px; text-align: center; width: 320px; }
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; font-size: 13px; margin-bottom: 5px; text-transform: uppercase; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #7a6e5d; border-radius: 8px; box-sizing: border-box; outline: none; }
        .btn-auth { background: #7a6e5d; color: #fff; padding: 12px; border: none; border-radius: 8px; cursor: pointer; text-transform: uppercase; font-weight: bold; width: 100%; }
        .switch-auth { margin-top: 20px; font-size: 13px; }
        .switch-auth a { color: #7a6e5d; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2>REGISTER</h2>
        
        <?php echo $notif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="register" class="btn-auth">Daftar Sekarang</button>
        </form>
        <div class="switch-auth">
            Sudah punya akun? <a href='index.php'>Login</a>
        </div>
    </div>
</body>
</html>