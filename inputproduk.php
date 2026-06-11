<?php 
include "boot.php"; 
include "koneksi.php";
?>

<style>
  body {
    background-color: #ffeef4;
    font-family: 'Poppins', sans-serif;
  }

  .card {
    background: #fff0f6;
    border: none;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-top: 40px;
  }

  .card-header {
    background: linear-gradient(90deg, #ffb6c1, #ff89aa);
    font-weight: bold;
    font-size: 18px;
    text-align: center;
    padding: 15px;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
  }

  label {
    font-weight: 500;
    color: #d81b60;
  }

  .form-control {
    border-radius: 10px;
    border: 2px solid #ffc1d6;
    background-color: #fff8fa;
    transition: 0.3s;
  }

  .form-control:focus {
    border-color: #ff74b1;
    box-shadow: 0 0 6px rgba(255, 116, 177, 0.5);
  }

  .btn-success {
    background-color: #ff74b1;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: bold;
    transition: 0.3s;
  }

  .btn-success:hover {
    background-color: #e05e9f;
    transform: scale(1.05);
  }

  .btn-secondary {
    background-color: #f8bbd0;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: bold;
    color: #333;
    transition: 0.3s;
  }

  .btn-secondary:hover {
    background-color: #f48fb1;
    color: white;
    transform: scale(1.05);
  }

  .container {
    position: relative;
  }

  /* Tombol keluar pojok kiri */
  .keluar {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #F48FB1;
    color: #fff;
    padding: 8px 12px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    transition: 0.3s;
  }
  .keluar:hover {
    background: #D81B60;
    transform: scale(1.05);
  }
</style>

<a href="dataproduk.php" class="keluar">⤴️ Kembali</a>

<div class="container col-6">
  <div class="card">
    <div class="card-header text-white">
      ✨ Tambah Produk 
    </div>
    <div class="card-body">
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label>Nama Produk</label>
          <input type="text" name="nama_produk" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Merk</label>
          <input type="text" name="merk" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Harga</label>
          <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Stok</label>
          <input type="number" name="stok" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">💾 Simpan</button>
        <a href="dataproduk.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>
</div>
<?php
if (isset($_POST['simpan'])) {
    $nama_produk = $_POST['nama_produk'];
    $merk = $_POST['merk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }
if (move_uploaded_file($tmp, "uploads/" . $gambar)) {
        $sql = "INSERT INTO produk (nama_produk, merk, harga, stok) 
                VALUES ('$nama_produk', '$merk', '$harga', '$stok')";
        mysqli_query($konek, $sql);

        echo "<script>alert('Data berhasil disimpan '); location='transaksi.php';</script>";
    } else {
        echo "<script>alert('Upload gambar gagal ');</script>";
    }
}
?>