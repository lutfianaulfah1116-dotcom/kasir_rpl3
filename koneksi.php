<?php
$konek = new mysqli("localhost", "root", "", "projek_kasir");

if ($konek->connect_error) {
    die("Konek gagal: " . $konek->connect_error);
}
?>