<?php
include "koneksi.php";

// Ambil ID produk yang dikirim dari halaman produk
$no = $_GET['id'];

// Deteksi nama kolom ID utama di tabel produk secara otomatis
$ambil_data = $konek->query("SELECT * FROM produk LIMIT 1");
$info_kolom = $ambil_data->fetch_fields();
$nama_kolom_id = $info_kolom[0]->name; 

// Hapus data dari tabel produk
$delete = $konek->query("DELETE FROM produk WHERE $nama_kolom_id = '$no'");
?>
<script type="text/javascript">
    alert("Data Produk Berhasil Dihapus");
    window.location.href="dataproduk.php"; // Setelah hapus, kembali ke data produk
</script>