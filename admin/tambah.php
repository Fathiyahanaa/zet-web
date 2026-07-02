<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    
    $filename = $_FILES['foto']['name'];
    $target_dir = "../"; 
    $target_file = $target_dir . basename($_FILES["foto"]["name"]);

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
        $insert = mysqli_query($koneksi, "INSERT INTO barang (nama_barang, harga, kategori, foto) VALUES ('$nama', '$harga', '$kategori', '$filename')");
        if ($insert) {
            header("Location: index.php");
        } else {
            echo "Gagal menyimpan ke database!";
        }
    } else {
        echo "Gagal mengupload gambar!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input, select { display: block; width: 300px; padding: 8px; margin-bottom: 15px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Tambah Barang Baru</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>
        
        <label>Harga</label>
        <input type="number" name="harga" required>
        
        <label>Kategori</label>
        <select name="kategori">
            <option value="MEN">MEN</option>
            <option value="WOMEN">WOMEN</option>
        </select>

        <label>Foto Produk</label>
        <input type="file" name="foto" accept="image/*" required>
        
        <button type="submit" name="submit">Simpan Barang</button>
    </form>
</body>
</html>