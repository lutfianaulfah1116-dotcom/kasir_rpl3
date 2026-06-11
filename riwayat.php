<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Riwayat Transaksi</title>
<style>
body { font-family: "Poppins", sans-serif; background: #ffe6f2; margin: 20px; }
h2 { color: #ff66a3; text-align: center; margin-bottom: 5px; }
table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(255,100,150,0.1);}
th, td { padding: 10px; text-align: center; border-bottom: 1px solid #ffe0eb;}
th { background-color: #ffb6c1; color: white;}
tr:hover { background-color: #fff0f5;}

/* Style tombol-tombol */
.btn-container { text-align: center; margin-bottom: 20px; margin-top: 15px; }
.btn-laporan { padding: 10px 20px; background-color: #ff66a3; color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
.btn-laporan:hover { background-color: #e6004c; transform: scale(1.05); }

.btn-detail, .btn-hapus { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
.btn-detail { background-color: #ff99cc; color: white; margin-right: 5px; font-weight: bold;}
.btn-detail:hover { background-color: #ff5fa3; }
.btn-hapus { background-color: #ff4d79; color: white; }
.btn-hapus:hover { background-color: #e6004c; }
</style>
</head>
<body>

  <div style="margin-bottom: 20px;">
      <a href="beranda.php" class="btn-kembali" style="background: #e768a5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: 500;">⬅ Kembali ke Beranda</a>
  </div>

  <h2>Riwayat Transaksi</h2>
  
  <div class="btn-container">
      <a href="laporan.php" class="btn-laporan">📈 Lihat Laporan Transaksi</a>
  </div>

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
$sql = $konek->query("SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC");

if($sql && $sql->num_rows > 0){
    while($row = $sql->fetch_assoc()){
        // Mengambil ID kunci utama baris tabel secara dinamis
        $nilai_kolom = array_values($row);
        $id_transaksi = $nilai_kolom[0];

        echo "<tr>
                <td>".$no++."</td>
                <td>".htmlspecialchars($row['nama_pelanggan'])."</td>
                <td>".htmlspecialchars($row['metode_pembayaran'])."</td>
                <td>Rp ".number_format($row['total_belanja'],0,',','.')."</td>
                <td>".$row['tanggal_transaksi']."</td>
                <td>
                    <a href='struk.php?id=".$id_transaksi."' class='btn-detail'>📑 Struk</a>
                    <a href='hapus.php?id=".$id_transaksi."' onclick=\"return confirm('Yakin ingin menghapus transaksi ini?')\" class='btn-hapus'>Hapus</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align:center;'>Belum ada riwayat transaksi.</td></tr>";
}
?>

</table>
</body>
</html>