<?php
include "boot.php";
include "koneksi.php";

$no_nota = isset($_GET['nota']) ? htmlspecialchars($_GET['nota']) : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Belanja - #<?= $no_nota; ?></title>
    <style>
        .struk-box {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border: 1px dashed #aaa;
            font-family: 'Courier New', Courier, monospace;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .flex-space { display: flex; justify-content: space-between; }
        @media print {
            .no-print { display: none; }
            .struk-box { border: none; box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body style="background-color: #f4f4f4;">

<div class="container text-center mt-4 no-print">
    <button onclick="window.print()" class="btn btn-success">🖨️ Cetak Struk (Print)</button>
    <a href="transaksi.php" class="btn btn-secondary">🔄 Transaksi Baru</a>
    <a href="riwayat.php" class="btn btn-secondary"> Riwayat Transaksi</a>
</div>

<div class="struk-box">
    <h3 class="text-center" style="margin-bottom: 5px;">🌸KASIR MINIMARKET🌸</h3>
    <p class="text-center" style="font-size: 12px; margin: 0;">Jl. raya smkn </p>
    <div class="line"></div>
    
    <p style="font-size: 13px; margin: 5px 0;">Nota: #<?= $no_nota; ?></p>
    <p style="font-size: 13px; margin: 5px 0;">Tanggal: <?= date('d-m-Y H:i'); ?></p>
    <div class="line"></div>

    <div style="font-size: 13px;">
        <p style="margin: 5px 0;"><strong>Sampel Produk Kasir</strong></p>
        <div class="flex-space">
            <span>1 pcs x Rp 50.000</span>
            <span>Rp 50.000</span>
        </div>
    </div>
    
    <div class="line"></div>
    <div class="flex-space" style="font-weight: bold;">
        <span>TOTAL BELANJA:</span>
        <span>Rp 50.000</span>
    </div>
    <div class="line"></div>
    <p class="text-center" style="font-size: 12px; margin-top: 20px;">~ Terima Kasih Atas Kunjungan Anda ~</p>
</div>

</body>
</html>