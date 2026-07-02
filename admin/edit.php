<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id = '$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $update = mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga='$harga', kategori='$kategori' WHERE id='$id'");
    if ($update) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input, select { display: block; width: 300px; padding: 8px; margin-bottom: 15px; }
        button { padding: 10px 20px; background: #ffc107; color: black; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Edit Data Barang</h2>
    <form action="" method="POST">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="<?= $row['nama_barang']; ?>" required>
        
        <label>Harga</label>
        <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
        
        <label>Kategori</label>
        <select name="kategori">
            <option value="MEN" <?= $row['kategori'] == 'MEN' ? 'selected' : ''; ?>>MEN</option>
            <option value="WOMEN" <?= $row['kategori'] == 'WOMEN' ? 'selected' : ''; ?>>WOMEN</option>
        </select>
        
        <button type="submit" name="submit">Update Barang</button>
    </form>
</body>
</html>