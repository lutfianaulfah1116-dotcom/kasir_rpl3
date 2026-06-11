<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pelanggan    = mysqli_real_escape_string($konek, $_POST['nama_pelanggan']);
    $alamat            = mysqli_real_escape_string($konek, $_POST['alamat']);
    $metode_pembayaran = mysqli_real_escape_string($konek, $_POST['metode_pembayaran']);
    $total_belanja     = $_POST['total_belanja'];

    $produk_id_array   = isset($_POST['produk_id']) ? $_POST['produk_id'] : [];
    $qty_array         = isset($_POST['qty']) ? $_POST['qty'] : [];

    if (empty($produk_id_array)) {
        echo "<script>alert('Keranjang masih kosong!'); window.location.href='transaksi.php';</script>";
        exit;
    }

    // Mulai database transaction untuk mengantisipasi error di tengah jalan
    mysqli_begin_transaction($konek);
    $sukses = true;
    $pesan_error = "";

    // [OPSIONAL] Jika kamu punya tabel penjualan untuk mencatat invoice:
    // $insert_penjualan = mysqli_query($konek, "INSERT INTO penjualan (nama_pelanggan, total) VALUES ('$nama_pelanggan', '$total_belanja')");
    // $id_penjualan = mysqli_insert_id($konek); 
    
    // Sebagai contoh sementara jika belum ada tabelnya, kita buat ID acak/palsu untuk nomor nota di struk
    $id_penjualan = time(); 

    foreach ($produk_id_array as $index => $id_produk) {
        $id_produk = mysqli_real_escape_string($konek, $id_produk);
        $qty_beli  = (int)$qty_array[$index];

        // 1. Ambil stok asli dari database berdasarkan ID produk ('no')
        $query_produk = mysqli_query($konek, "SELECT nama_produk, stok FROM produk WHERE no = '$id_produk'");
        $data_produk  = mysqli_fetch_assoc($query_produk);

        if ($data_produk) {
            $stok_sekarang = (int)$data_produk['stok'];
            $nama_produk   = $data_produk['nama_produk'];

            // 2. Validasi ketersediaan stok fisik
            if ($stok_sekarang < $qty_beli) {
                $sukses = false;
                $pesan_error = "Stok '$nama_produk' tidak cukup! Sisa stok: $stok_sekarang.";
                break;
            }

            // 3. Kurangi nilai stok
            $stok_baru = $stok_sekarang - $qty_beli;

            // 4. Update stok baru ke tabel produk
            $update_stok = mysqli_query($konek, "UPDATE produk SET stok = '$stok_baru' WHERE no = '$id_produk'");
            
            if (!$update_stok) {
                $sukses = false;
                $pesan_error = "Gagal memperbarui database produk.";
                break;
            }
        } else {
            $sukses = false;
            $pesan_error = "Produk tidak ditemukan.";
            break;
        }
    }

    if ($sukses) {
        mysqli_commit($konek);
        // Alihkan halaman secara otomatis ke file struk.php dengan membawa ID transaksi
        echo "<script>
                alert('Transaksi Berhasil!');
                window.location.href = 'struk.php?nota=$id_penjualan';
              </script>";
        exit;
    } else {
        mysqli_rollback($konek);
        echo "<script>
                alert('Transaksi Gagal! \\n$pesan_error');
                window.location.href = 'transaksi.php';
              </script>";
        exit;
    }
} else {
    header("Location: transaksi.php");
    exit;
}
?>