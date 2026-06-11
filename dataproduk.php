<?php
include "boot.php"; 
include "koneksi.php";

// PROSES SIMPAN PRODUK (Jika tombol simpan di dalam modal ditekan)
if (isset($_POST['simpan_produk'])) {
    $pure_nama   = mysqli_real_escape_string($konek, $_POST['nama_produk']);
    $merk        = mysqli_real_escape_string($konek, $_POST['merk']);
    $harga       = mysqli_real_escape_string($konek, $_POST['harga']);
    $stok        = mysqli_real_escape_string($konek, $_POST['stok']);
    $satuan      = mysqli_real_escape_string($konek, $_POST['satuan']); 

    // Trik: Satuan digabung ke nama produk dengan format pemisah khusus " [Satuan]"
    $nama_produk = $pure_nama . " [" . $satuan . "]";

    $insert = mysqli_query($konek, "INSERT INTO produk (nama_produk, merk, harga, stok) VALUES ('$nama_produk', '$merk', '$harga', '$stok')");

    if ($insert) {
        echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location.href = 'dataproduk.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambah produk: " . mysqli_error($konek) . "');</script>";
    }
}

// Menangkap kata kunci pencarian jika ada
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($konek, $_GET['cari']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Produk</title>
  <style>
    body {
      background-color: #ffeef4;
      font-family: 'Poppins', sans-serif;
    }

    /* Tombol keluar pojok kiri atas */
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
    .keluar:hover {
      background: #D81B60;
      color: #fff;
      transform: scale(1.05);
    }

    .tombol-tambah {
      display: inline-block;
      background: #ff8fc1;
      color: #fff;
      border: none;
      transition: 0.3s;
      text-decoration: none;
      font-weight: bold;
      padding: 12px 24px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .tombol-tambah:hover {
      background: #ff74b1;
      color: #fff;
      transform: scale(1.05);
    }

    /* Desain Kotak Pencarian */
    .search-container {
      max-width: 500px;
      margin: 0 auto 25px auto;
    }

    .btn-cari {
      background-color: #ff74b1;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 0 10px 10px 0;
      padding: 0 20px;
    }
    .btn-cari:hover {
      background-color: #e05e9f;
      color: white;
    }
    .btn-reset {
      background-color: #ccc;
      color: #333;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      padding: 10px 20px;
      text-decoration: none;
      display: inline-block;
    }
    .btn-reset:hover {
      background-color: #bbb;
      color: #333;
    }

    /* Tabel Soft Pink */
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

    tbody tr:nth-child(even) {
      background-color: #ffe3ef;
    }

    tbody tr:hover {
      background-color: #ffd3e1;
    }

    tbody td {
      padding: 12px !important;
      vertical-align: middle;
      color: #444;
    }

    .btn-danger.btn-sm {
      background: #ff4e78;
      border: none;
      font-weight: bold;
      padding: 6px 15px;
      border-radius: 8px;
    }

    .btn-danger.btn-sm:hover {
      background: #e63c63;
    }

    /* Gaya Kustom untuk Modal */
    .modal-content {
      border-radius: 20px;
      background-color: #fff0f6;
      border: none;
    }
    .modal-header {
      background: linear-gradient(90deg, #ffc1d6, #ff9cc7);
      color: white;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }
    .form-control {
      border-radius: 10px;
      border: 2px solid #ffc1d6;
    }
    .form-control:focus {
      border-color: #ff74b1;
      box-shadow: 0 0 5px rgba(255, 116, 177, 0.5);
    }
    
    /* Badge styling untuk Satuan */
    .badge-satuan {
      background-color: #d81b60;
      color: white;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<a href="beranda.php" class="keluar">⤴️ Keluar</a>

<div class="container mt-5 text-center">

  <div class="row align-items-center" style="margin-top: 60px; margin-bottom: 20px;">
    
    <div class="col-md-4"></div>
    
    <div class="col-md-4 text-center">
      <button type="button" class="btn tombol-tambah" data-bs-toggle="modal" data-bs-target="#modalTambah">
        ➕ Tambah Produk Baru
      </button>
    </div>
    
    <div class="col-md-4 text-end">
      <form action="" method="GET" class="d-flex justify-content-end align-items-center gap-2">
        <div class="input-group" style="max-width: 350px;">
          <input type="text" name="cari" class="form-control" placeholder="Cari nama produk atau merk..." value="<?= htmlspecialchars($keyword); ?>">
          <button class="btn btn-cari" type="submit">🔍 Cari</button>
        </div>
        <?php if (!empty($keyword)): ?>
          <a href="dataproduk.php" class="btn btn-reset">🔄 Reset</a>
        <?php endif; ?>
      </form>
    </div>

  </div>

  <?php if (!empty($keyword)): ?>
    <div class="alert alert-light text-start mb-3" style="border-radius: 10px; border-left: 5px solid #ff74b1;">
      Hasil pencarian untuk kata kunci: <strong>"<?= htmlspecialchars($keyword); ?>"</strong>
    </div>
  <?php endif; ?>

  <table class="table table-bordered table-striped align-middle text-center">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Merk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Satuan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $id = 1;
      
      if (!empty($keyword)) {
          $query_string = "SELECT * FROM produk WHERE nama_produk LIKE '%$keyword%' OR merk LIKE '%$keyword%' ORDER BY nama_produk ASC";
      } else {
          $query_string = "SELECT * FROM produk ORDER BY no DESC"; 
      }
      
      $query = mysqli_query($konek, $query_string);
      
      if(mysqli_num_rows($query) > 0) {
          while ($data = mysqli_fetch_assoc($query)) {
              $db_nama = $data['nama_produk'];
              $tampil_nama = $db_nama;
              $tampil_satuan = "Pcs"; // Default jika data lama tidak punya info satuan

              // Logika memisahkan Nama Produk dengan Satuan yang tersimpan di DB
              if (strpos($db_nama, ' [') !== false && strpos($db_nama, ']') !== false) {
                  $exp1 = explode(' [', $db_nama);
                  $tampil_nama = $exp1[0]; // Ambil nama produknya saja
                  $exp2 = explode(']', $exp1[1]);
                  $tampil_satuan = $exp2[0]; // Ambil isi dalam kurung siku sebagai satuan
              } elseif (strpos($db_nama, ' (Dus)') !== false) {
                  // Antisipasi data "mie (Dus)" yang terlanjur masuk di screenshot kamu
                  $tampil_nama = str_replace(' (Dus)', '', $db_nama);
                  $tampil_satuan = 'Dus';
              }
          ?>
            <tr>
              <td><?= $id++; ?></td>
              <td class="text-start ps-4"><?= htmlspecialchars($tampil_nama); ?></td>
              <td><?= htmlspecialchars($data['merk']); ?></td>
              <td>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></td>
              <td><?= $data['stok']; ?></td>
              <td>
                <span class="badge-satuan"><?= htmlspecialchars($tampil_satuan); ?></span>
              </td>
              <td>
                <a href="hapusproduk.php?id=<?= $data['no']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">🗑 Hapus</a>
              </td>
            </tr>
          <?php 
          }
      } else {
          echo "<tr><td colspan='7' style='padding: 30px !important; color: #999;'>❌ Data produk yang dicari tidak ditemukan.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTambahLabel" style="font-weight: bold; color: white;">📦 Tambah Produk</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="POST">
        <div class="modal-body text-start">
          <div class="mb-3">
            <label class="form-label" style="color: #000000; font-weight: 500;">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="color: #000000; font-weight: 500;">Merk</label>
            <input type="text" name="merk" class="form-control" placeholder="Masukkan merk/brand" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="color: #000000; font-weight: 500;">Satuan Jual</label>
            <select name="satuan" class="form-control" required>
              <option value="Pcs">Per Pcs (Satuan)</option>
              <option value="Dus">Per Dus (Karton)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" style="color: #000000; font-weight: 500;">Harga Jual (Rp)</label>
            <input type="number" name="harga" class="form-control" placeholder="Masukkan harga sesuai satuan di atas" min="0" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="color: #000000; font-weight: 500;">Jumlah Stok</label>
            <input type="number" name="stok" class="form-control" placeholder="Masukkan jumlah stok" min="0" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" style="border-radius: 10px;" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="simpan_produk" class="btn" style="background-color: #ff74b1; color: white; border-radius: 10px; font-weight: bold;">💾 Simpan Barang</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>