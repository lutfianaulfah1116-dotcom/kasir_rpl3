<?php
include "koneksi.php";

// filter tanggal
$tgl1 = $_GET['tgl1'] ?? '';
$tgl2 = $_GET['tgl2'] ?? '';

if ($tgl1 && $tgl2) {
  // Ditambahkan query penanganan jam (00:00:00 sampai 23:59:59) agar data di tanggal akhir tetap terbaca penuh
  $query = mysqli_query($konek, "SELECT * FROM transaksi WHERE tanggal_transaksi BETWEEN '$tgl1 00:00:00' AND '$tgl2 23:59:59' ORDER BY tanggal_transaksi DESC");
} else {
  $query = mysqli_query($konek, "SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Laporan Transaksi</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #ffe6f2;
      margin: 20px;
    }

    h2 {
      text-align: center;
      color: #ff66a3;
    }

    form {
      text-align: center;
      margin-bottom: 20px;
    }

    input[type=date] {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ffb3cc;
      background: white;
    }

    button {
      background: #ff99cc;
      border: none;
      color: white;
      padding: 11px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }
    
    button:hover {
      background: #ff66a3;
    }

    /* Style tombol kembali */
    .btn-kembali {
      background: #6c757d;
      color: white;
      padding: 11px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
      margin-right: 10px;
      font-size: 14px;
    }
    .btn-kembali:hover {
      background: #5a6268;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(255,100,150,0.1);
    }

    th, td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid #ffe0eb;
    }

    th {
      background-color: #ffb6c1;
      color: white;
    }

    tr:hover {
      background-color: #fff0f5;
    }
  </style>
</head>
<body>
  <h2>Laporan Transaksi</h2>

  <form method="get">
    <a href="beranda.php" class="btn-kembali">⬅ Kembali </a>
    
    <input type="date" name="tgl1" value="<?= $tgl1 ?>" required>
    <span style="color: #ff66a3; font-weight: bold;"> s/d </span>
    <input type="date" name="tgl2" value="<?= $tgl2 ?>" required>
    <button type="submit">🔍 Tampilkan</button>
  </form>

  <table>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Nama Pelanggan</th>
      <th>Metode Pembayaran</th>
      <th>Total Belanja</th>
    </tr>

    <?php
    $no = 1;
    $total_semua = 0;
    if(mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $total_semua += $row['total_belanja'];
            echo "<tr>
                    <td>".$no++."</td>
                    <td>".$row['tanggal_transaksi']."</td>
                    <td>".htmlspecialchars($row['nama_pelanggan'])."</td>
                    <td>".htmlspecialchars($row['metode_pembayaran'])."</td>
                    <td>Rp ".number_format($row['total_belanja'],0,',','.')."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='color: red; font-weight: bold;'>Tidak ada data transaksi pada tanggal ini.</td></tr>";
    }
    ?>
  </table>

  <h3 style="text-align:right; margin-top:20px; color:#ff66a3; padding-right: 20px;">
    Total Semua: Rp <?= number_format($total_semua,0,',','.') ?>
  </h3>
</body>
</html>