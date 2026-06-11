<?php
include "koneksi.php";

// Mengambil ID yang dikirim dari tombol hapus di riwayat.php
$no = $_GET['id'];

// Perbaikan: Menghapus dari tabel transaksi, bukan tabel produk
// Kita gunakan array_values untuk mendeteksi nama kolom ID di database Anda secara otomatis
$ambil_data = $konek->query("SELECT * FROM transaksi LIMIT 1");
$info_kolom = $ambil_data->fetch_fields();
$nama_kolom_id = $info_kolom[0]->name; 

// Eksekusi hapus data transaksi
$delete = $konek->query("DELETE FROM transaksi WHERE $nama_kolom_id = '$no'");
?>
<script type="text/javascript">
    alert("Data Berhasil Dihapus");
    window.location.href="riwayat.php"; // Perbaikan: Dialihkan kembali ke riwayat.php, bukan produk.php
</script>