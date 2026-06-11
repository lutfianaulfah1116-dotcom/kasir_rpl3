<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];

    $sql = "INSERT INTO produk (nama_produk, harga, stok, kategori) 
            VALUES ('$nama', '$harga', '$stok', '$kategori')";

    if ($db->execute($sql)) {
        echo "<script>alert('Produk berhasil ditambahkan!'); window.location='daftar_produk.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>
<h2>Tambah Produk Baru</h2>
<form method="post">
    Nama Produk: <input type="text" name="nama_produk" required><br><br>
    Harga: <input type="number" name="harga" required><br><br>
    Stok: <input type="number" name="stok" required><br><br>
    Kategori: <input type="text" name="kategori"><br><br>
    <button type="submit">Tambah Produk</button>
</form>
</body>
</html>