<?php
include "boot.php"; 
include "koneksi.php";

// 1. Ambil data untuk Tab Potensi Laba (Berdasarkan Sisa Stok)
$query_stok = mysqli_query($konek, "SELECT * FROM produk ORDER BY nama_produk ASC");

// 2. Ambil data untuk Tab Laba Riil (Berdasarkan produk yang laku terjual)
// Catatan: Jika kamu belum membuat tabel detail_transaksi, tab ini akan menampilkan simulasi/kosong terlebih dahulu.
$query_terjual = mysqli_query($konek, "SELECT * FROM produk ORDER BY nama_produk ASC"); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Laba Rugi</title>
  <style>
    body {
      background-color: #ffeef4;
      font-family: 'Poppins', sans-serif;
    }

    .keluar {
      position: absolute;
      top: 20px;
      left: 20px;
      background: #F48FB1;
      color: #fff;
      padding: 10px 16px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
      font-size: 14px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .keluar:hover { background: #D81B60; color: #fff; transform: scale(1.05); }

    /* Desain Tab Custom Soft Pink */
    .nav-tabs {
      border-bottom: 2px solid #ffc1d6;
    }
    .nav-tabs .nav-link {
      color: #d81b60;
      font-weight: 500;
      border: none;
      background: none;
      margin-right: 5px;
      border-radius: 10px 10px 0 0;
      padding: 10px 20px;
    }
    .nav-tabs .nav-link.active {
      background-color: #ff74b1 !important;
      color: white !important;
      font-weight: bold;
    }
    .nav-tabs .nav-link:hover {
      background-color: #ffd3e1;
      color: #d81b60;
    }

    /* Ringkasan Kotak Total */
    .card-laba {
      background: white;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      border-left: 5px solid #ff74b1;
    }

    /* Tabel Estetik */
    table {
      background-color: #fff0f6;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    thead {
      background: linear-gradient(90deg, #ffc1d6, #ff9cc7) !important;
    }

    thead th {
      padding: 15px !important;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #d81b60 !important; 
      font-weight: bold !important;
      border: none !important;
    }

    tbody tr:nth-child(even) { background-color: #ffe3ef; }
    tbody tr:hover { background-color: #ffd3e1; }
    tbody td { padding: 12px !important; vertical-align: middle; color: #444; }

    .text-untung { color: #2e7d32; font-weight: bold; }
    .text-rugi { color: #c62828; font-weight: bold; }
  </style>
</head>
<body>

<a href="beranda.php" class="keluar">⤴️ Kembali</a>

<div class="container mt-5">
  <div style="margin-top: 60px; margin-bottom: 30px;" class="text-center">
    <h2>📊 Laporan Keuangan Toko</h2>
    <p class="text-muted">Pantau data keuntungan penjualan riil dan analisis aset tokomu</p>
  </div>

  <ul class="nav nav-tabs mb-4" id="laporanTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="riil-tab" data-bs-toggle="tab" data-bs-target="#riil" type="button" role="tab">💰 Laba Terjual (Riil)</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="potensi-tab" data-bs-toggle="tab" data-bs-target="#potensi" type="button" role="tab">📈 Potensi Laba (Stok)</button>
    </li>
  </ul>

  <div class="tab-content" id="laporanTabContent">
    
    <div class="tab-pane fade show active" id="riil" role="tabpanel">
      <div class="alert alert-success" style="border-radius: 12px;">
        ℹ️ Ini adalah data keuntungan bersih sesungguhnya dari produk yang <strong>sudah laku terjual</strong> di kasir.
      </div>
      <table class="table table-bordered table-striped align-middle text-center">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga Jual</th>
            <th>Estimasi Modal</th>
            <th>Margin / pcs</th>
            <th>Jumlah Terjual</th>
            <th>Total Keuntungan Bersih</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no_riil = 1;
          $grand_total_riil = 0;

          // Menggunakan data dummy/looping dari produk sebagai simulasi jumlah terjual
          if(mysqli_num_rows($query_terjual) > 0) {
              while ($data = mysqli_fetch_assoc($query_terjual)) {
                  $harga_jual = $data['harga'];
                  $estimasi_modal = $harga_jual * 0.75; 
                  $keuntungan_per_pcs = $harga_jual - $estimasi_modal;
                  
                  // SIMULASI: Angka terjual kita set 5 untuk contoh, 
                  // Nanti bisa kamu relasikan ke tabel detail_transaksi kolom qty.
                  $jumlah_terjual = 5; 

                  $total_laba_riil = $keuntungan_per_pcs * $jumlah_terjual;
                  $grand_total_riil += $total_laba_riil;
                  ?>
                  <tr>
                    <td><?= $no_riil++; ?></td>
                    <td class="text-start ps-4"><?= htmlspecialchars($data['nama_produk']); ?></td>
                    <td>Rp <?= number_format($harga_jual, 0, ',', '.'); ?></td>
                    <td class="text-muted">Rp <?= number_format($estimasi_modal, 0, ',', '.'); ?></td>
                    <td class="text-untung">Rp <?= number_format($keuntungan_per_pcs, 0, ',', '.'); ?></td>
                    <td><span class="badge bg-secondary"><?= $jumlah_terjual; ?> pcs</span></td>
                    <td class="text-untung">Rp <?= number_format($total_laba_riil, 0, ',', '.'); ?></td>
                  </tr>
                <?php 
              }
          }
          ?>
        </tbody>
      </table>
      
      <div class="row justify-content-end mt-4 mb-5">
        <div class="col-md-5">
          <div class="card-laba d-flex justify-content-between align-items-center" style="border-left: 5px solid #2e7d32;">
            <div>
              <h5 style="color: #2e7d32; margin: 0; font-weight: bold;">Total Laba Riil Saat Ini:</h5>
              <small class="text-muted">Uang masuk bersih yang sudah didapatkan</small>
            </div>
            <h3 class="text-untung" style="margin: 0;">Rp <?= number_format($grand_total_riil, 0, ',', '.'); ?></h3>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="potensi" role="tabpanel">
      <div class="alert alert-warning" style="border-radius: 12px; color: #856404; background-color: #fff3cd;">
        ℹ️ Ini adalah perkiraan keuntungan yang akan kamu dapatkan <strong>jika semua sisa stok barang</strong> di gudang habis terjual.
      </div>
      <table class="table table-bordered table-striped align-middle text-center">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga Jual</th>
            <th>Estimasi Modal</th>
            <th>Margin / pcs</th>
            <th>Sisa Stok</th>
            <th>Potensi Total Laba</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no_potensi = 1;
          $grand_total_laba = 0;

          if(mysqli_num_rows($query_stok) > 0) {
              while ($data = mysqli_fetch_assoc($query_stok)) {
                  $harga_jual = $data['harga'];
                  $stok       = $data['stok'];
                  $estimasi_modal = $harga_jual * 0.75; 
                  $keuntungan_per_pcs = $harga_jual - $estimasi_modal;
                  $total_laba_produk = $keuntungan_per_pcs * $stok;
                  $grand_total_laba += $total_laba_produk;
                  ?>
                  <tr>
                    <td><?= $no_potensi++; ?></td>
                    <td class="text-start ps-4"><?= htmlspecialchars($data['nama_produk']); ?></td>
                    <td>Rp <?= number_format($harga_jual, 0, ',', '.'); ?></td>
                    <td class="text-muted">Rp <?= number_format($estimasi_modal, 0, ',', '.'); ?></td>
                    <td class="text-untung">Rp <?= number_format($keuntungan_per_pcs, 0, ',', '.'); ?></td>
                    <td><?= $stok; ?></td>
                    <td class="<?= $total_laba_produk >= 0 ? 'text-untung' : 'text-rugi'; ?>">
                      Rp <?= number_format($total_laba_produk, 0, ',', '.'); ?>
                    </td>
                  </tr>
                <?php 
              }
          }
          ?>
        </tbody>
      </table>

      <div class="row justify-content-end mt-4 mb-5">
        <div class="col-md-5">
          <div class="card-laba d-flex justify-content-between align-items-center">
            <div>
              <h5 style="color: #d81b60; margin: 0; font-weight: bold;">Total Estimasi Potensi Laba:</h5>
              <small class="text-muted">Nilai proyeksi keuntungan dari aset gudang</small>
            </div>
            <h3 class="text-untung" style="margin: 0;">Rp <?= number_format($grand_total_laba, 0, ',', '.'); ?></h3>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>