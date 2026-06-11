<?php
include 'koneksi.php';

if(isset($_POST['submit'])){ // tombol submit
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $total_belanja = $_POST['total_belanja'];

    $sql = "INSERT INTO transaksi (nama_pelanggan, metode_pembayaran, total_belanja, tanggal_transaksi)
            VALUES ('$nama_pelanggan', '$metode_pembayaran', '$total_belanja', NOW())";

    if($konek->query($sql)){
        echo "Transaksi berhasil disimpan";
        header("Location: riwayat.php"); 
    } else {
        echo "Error: ".$konek->error;
    }
}
?>