<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Zet - Transfer Bank</title>
    <style>
        body { margin: 0; font-family: Arial; background: #fff; color: #7a6e5d; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .bank-box { border: 1px solid #eee; padding: 40px; border-radius: 20px; text-align: center; max-width: 400px; }
        .rekening { background: #fcfdec; padding: 20px; border-radius: 10px; font-size: 20px; font-weight: bold; margin: 20px 0; letter-spacing: 2px; }
        .btn-done { background: #7a6e5d; color: #fff; padding: 15px 30px; border: none; border-radius: 10px; cursor: pointer; text-transform: uppercase; font-weight: bold; width: 100%; }
    </style>
</head>
<body>
    <div class="bank-box">
        <h2>Transfer Bank</h2>
        <p>Silakan transfer ke nomor rekening berikut:</p>
        <div class="rekening">BCA 1234567890</div>
        <p style="font-size: 13px; color: #888; margin-bottom: 30px;">A/N ZET OFFICIAL CLOTHING</p>
        
        <button class="btn-done" onclick="location.href='sukses.php'">Saya Sudah Transfer</button>
    </div>
</body>
</html>