<?php
include "koneksi.php"; // file koneksi kamu

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query hapus data
    $query = "DELETE FROM hapus WHERE id='$id'";
    $hasil = mysqli_query($konek, $query);

    if ($hasil) {
        echo "<script>alert('Data berhasil dihapus'); window.location='dataproduk.php';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus'); window.location='dataproduk.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location='dataproduk.php';</script>";
}
?>