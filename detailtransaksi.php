<?php
include "koneksi.php";
$id_transaksi = $_GET['id'];

// Mengambil data induk transaksi
$transaksi = mysqli_fetch_assoc(mysqli_query($konek, "SELECT * FROM transaksi WHERE id = '$id_transaksi'"));

// Mengambil data detail barang yang dibeli (membaca tabel detail_transaksi)
$detail = mysqli_query($konek, "SELECT * FROM detail_transaksi WHERE id_transaksi = '$id_transaksi'");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Riwayat Transaksi</title>
    <style>
        body { font-family: "Poppins", sans-serif; background: #fff0f5; margin: 20px; }
        h2 { color: #ff66a3; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; margin-top: 15px; }
        th, td { padding: 10px; text-align: center; border-bottom: 1px solid #ffe0eb; }
        th { background-color: #ffb6c1; color: white; }
        tr:hover { background-color: #fff5f8; }
        .back-btn { background-color: #ff99cc; color: white; padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; margin-top: 15px; }
        .back-btn:hover { background-color: #ff66a3; }
    </style>
</head>
<body>
    <h2>Detail Transaksi</h2>
    <p><b>Nama Pelanggan:</b> <?= htmlspecialchars($transaksi['nama_pelanggan']) ?></p>
    <p><b>Metode Pembayaran:</b> <?= htmlspecialchars($transaksi['metode_pembayaran']) ?></p>
    <p><b>Tanggal:</b> <?= $transaksi['tanggal_transaksi'] ?></p>
    <p><b>Total Belanja:</b> Rp <?= number_format($transaksi['total_belanja'],0,',','.') ?></p>

    <h3>Daftar Produk:</h3>
    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($detail)) { ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td>Rp <?= number_format($row['subtotal'],0,',','.') ?></td>
          </tr>
        <?php } ?>
    </table>

    <button class="back-btn" onclick="window.location.href='riwayat.php'">⬅ Kembali</button>
</body>
</html>