<?php
session_start();
include 'koneksi.php';
$notif = "";

// Jika sudah login, langsung lempar ke home.php
if (isset($_SESSION['login'])) {
    header("Location: home.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cari username di database
    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Cek kecocokan password yang dienkripsi
        if (password_verify($password, $row['password'])) {
            // Set session login sukses
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            
            header("Location: home.php");
            exit;
        }
    }
    $notif = "<div style='color: red; margin-bottom: 15px;'>Username atau Password salah!</div>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - Login</title>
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
        <h2>LOGIN</h2>
        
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
            <button type="submit" name="login" class="btn-auth">Masuk</button>
        </form>
        <div class="switch-auth">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>
    </div>
</body>
</html>