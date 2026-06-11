<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <style>
        body { font-family: "Poppins", sans-serif; background: #ffe6f2; margin: 20px; }
        h2 { color: #ff66a3; text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(255,100,150,0.1);}
        th, td { padding: 10px; text-align: center; border-bottom: 1px solid #ffe0eb;}
        th { background-color: #ffb6c1; color: white;}
        tr:hover { background-color: #fff0f5;}
        .btn-detail, .btn-hapus { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-detail { background-color: #ff99cc; color: white; margin-right: 5px; }
        .btn-detail:hover { background-color: #ff66a3; }
        .btn-hapus { background-color: #ff4d79; color: white; }
        .btn-hapus:hover { background-color: #e6004c; }
    </style>
</head>
<body>
    <h2>Riwayat Transaksi</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Metode Pembayaran</th>
            <th>Total Belanja</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        // Ambil data dari tabel transaksi
        $sql = $konek->query("SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC");

        if($sql->num_rows > 0){
            while($row = $sql->fetch_assoc()){
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".htmlspecialchars($row['nama_pelanggan'])."</td>
                        <td>".htmlspecialchars($row['metode_pembayaran'])."</td>
                        <td>Rp ".number_format($row['total_belanja'],0,',','.')."</td>
                        <td>".$row['tanggal_transaksi']."</td>
                        <td>
                            <a href='detail_riwayat.php?id=".$row['id']."' class='btn-detail'>Lihat</a>
                            <a href='hapus_transaksi.php?id=".$row['id']."' onclick=\"return confirm('Yakin ingin menghapus transaksi ini?')\" class='btn-hapus'>Hapus</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Belum ada riwayat transaksi.</td></tr>";
        }
        ?>
    </table>
</body>
</html>