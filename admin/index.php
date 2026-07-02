<?php
include '../koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - ZET</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        table, th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        th { background-color: #333; color: white; }
        .btn { padding: 8px 14px; text-decoration: none; border-radius: 4px; color: white; font-size: 14px; }
        .btn-tambah { background-color: #28a745; display: inline-block; margin-bottom: 15px; }
        .btn-edit { background-color: #ffc107; color: black; margin-right: 5px; }
        .btn-hapus { background-color: #dc3545; }
        img { width: 80px; height: auto; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Dashboard Admin - Kelola Barang ZET</h2>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Barang Baru</a>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($query)) { 
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><img src="../<?= $row['foto']; ?>" alt="Foto"></td>
                <td><?= $row['nama_barang']; ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['kategori']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>