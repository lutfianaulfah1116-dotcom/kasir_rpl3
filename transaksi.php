<?php
include "boot.php";
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <style>
        body { background-color: #ffeef4; font-family: 'Poppins', sans-serif; }
        .card { background: #fff0f6; border: none; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 40px; }
        .card-header { background: linear-gradient(90deg, #ffb6c1, #ff89aa); font-weight: bold; font-size: 18px; text-align: center; padding: 15px; border-top-left-radius: 20px; border-top-right-radius: 20px; color: white;}
        label { font-weight: 500; color: #d81b60; }
        .form-control { border-radius: 10px; border: 2px solid #ffc1d6; background-color: #fff8fa; transition: 0.3s; }
        .form-control:focus { border-color: #ff74b1; box-shadow: 0 0 6px rgba(255, 116, 177, 0.5); }
        .btn-pink { background-color: #ff74b1; border: none; padding: 10px 20px; border-radius: 10px; font-weight: bold; transition: 0.3s; color: white; }
        .btn-pink:hover { background-color: #e05e9f; transform: scale(1.05); }
        .btn-pink-besar { background-color: #ff89aa; color: white; font-weight: bold; padding: 12px; border: none; border-radius: 10px; }
        .btn-pink-besar:hover { background-color: #e05e9f; }
        
        /* Style Tambahan untuk Modal QR Code */
        .modal-content { border-radius: 20px; background-color: #fff0f6; border: none; }
        .modal-header { background: linear-gradient(90deg, #ffb6c1, #ff89aa); color: white; border-top-left-radius: 20px; border-top-right-radius: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mt-4">🧾 Transaksi Kasir</h2>

    <form id="formTransaksi" action="prosestransaksi.php" method="POST">
        
        <div class="card mb-3">
            <div class="card-header">Data Pelanggan</div>
            <div class="card-body">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" required>
                <label class="mt-2">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer (QRIS / Bank)</option>
                </select>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Pilih Produk</div>
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <select id="produk" class="form-control">
                            <option value="">-- Pilih Produk --</option>
                            <?php
                            $q = mysqli_query($konek, "SELECT * FROM produk");
                            while($data = mysqli_fetch_array($q)){
                                $nilai_kolom = array_values($data);
                                $id_produk = $nilai_kolom[0]; 
                                
                                // DI SINI PERUBAHANNYA: Memisahkan nama produk dan harga menggunakan atribut 'data-'
                                echo "<option value='".$id_produk."' data-nama='".htmlspecialchars($data['nama_produk'])."' data-harga='".$data['harga']."'>"
                                    .$data['nama_produk']." - Rp ".number_format($data['harga'],0,',','.').
                                "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" id="qty" class="form-control" placeholder="Qty" value="1" min="1">
                    </div>
                    <div class="col-md-4">
                        <button type="button" id="tambah" class="btn btn-pink w-100">➕ Tambah ke Keranjang</button>
                    </div>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-pink">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="keranjang"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <h4 class="text-end">Total: Rp <span id="total">0</span></h4>
        <input type="hidden" name="total_belanja" id="total_belanja" value="0">

        <button type="submit" class="btn btn-pink-besar w-100 mt-3">💰 Proses Transaksi</button>
    </form>
</div>

<div class="modal fade" id="modalBarcode" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalBarcodeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title w-100 font-weight-bold" id="modalBarcodeLabel">📱 PINDAI UNTUK PEMBAYARAN</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted">Silakan pindai QR Code di bawah ini menggunakan e-Wallet (OVO, Dana, GoPay, LinkAja) atau Mobile Banking:</p>
        
        <div class="p-3 bg-white d-inline-block rounded shadow-sm mb-3">
            <canvas id="qrCodeCanvas"></canvas>
        </div>
        
        <h3 class="text-danger font-weight-bold">Total: Rp <span id="total_modal">0</span></h3>
        <small class="text-secondary d-block mt-1">Harap konfirmasi jika pembayaran sudah berhasil dimasukkan.</small>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary font-weight-bold px-4" data-bs-dismiss="modal" style="border-radius: 10px;">❌ Batal</button>
        <button type="button" id="btnSelesaiBayar" class="btn btn-success font-weight-bold px-4" style="border-radius: 10px;">✅ Konfirmasi & Cetak Struk</button>
      </div>
    </div>
  </div>
</div>

<script>
const keranjangBody = document.getElementById("keranjang");
const totalText = document.getElementById("total");
const totalInput = document.getElementById("total_belanja");
let total = 0;
let modalQR; 

document.getElementById("tambah").addEventListener("click", () => {
    const select = document.getElementById("produk");
    const id = select.value;
    const qtyInput = document.getElementById("qty");
    const qty = Number(qtyInput.value);

    if (id === "" || id === null || id === undefined) {
        alert("Pilih produk dulu!");
        return;
    }
    if (!qty || qty <= 0) {
        alert("Qty harus lebih dari 0!");
        return;
    }

    const selectedOption = select.options[select.selectedIndex];
    
    // DI SINI PERUBAHANNYA: Mengambil nama dan harga secara terpisah lewat atribut data
    const nama = selectedOption.getAttribute("data-nama");
    const harga = Number(selectedOption.getAttribute("data-harga"));
    
    const subtotal = harga * qty;

    const row = document.createElement("tr");
    row.innerHTML = `
        <td>
            <input type="hidden" name="produk_id[]" value="${id}">
            <input type="hidden" name="nama_produk[]" value="${nama}">
            ${nama}
        </td>
        <td>
            <input type="hidden" name="harga[]" value="${harga}">
            Rp ${harga.toLocaleString('id-ID')}
        </td>
        <td>
            <input type="hidden" name="qty[]" value="${qty}">
            ${qty}
        </td>
        <td>
            <input type="hidden" name="subtotal[]" value="${subtotal}">
            Rp ${subtotal.toLocaleString('id-ID')}
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove(); updateTotal();">X</button>
        </td>
    `;
    
    keranjangBody.appendChild(row);
    updateTotal();
    qtyInput.value = 1;
    select.value = "";
});

function updateTotal() {
    let rows = document.querySelectorAll("#keranjang tr");
    total = 0;
    rows.forEach(row => {
        const inputSubtotal = row.querySelector('input[name="subtotal[]"]');
        if (inputSubtotal) {
            total += parseInt(inputSubtotal.value);
        }
    });
    totalText.textContent = total.toLocaleString('id-ID');
    totalInput.value = total;
}

// ================= HANDLER POP-UP BARCODE TRANSFER =================
document.getElementById("formTransaksi").addEventListener("submit", function(e) {
    const metode = document.getElementById("metode_pembayaran").value;
    
    if (total === 0) {
        alert("Keranjang belanja masih kosong!");
        e.preventDefault();
        return;
    }

    if (metode === "Transfer") {
        e.preventDefault(); 
        
        document.getElementById("total_modal").textContent = total.toLocaleString('id-ID');

        const teksQRJalurTransfer = "DOKU_QRIS_STANDAR_ATAU_REKENING_BANK_TOTAL_" + total;

        const qr = new QRious({
            element: document.getElementById('qrCodeCanvas'),
            value: teksQRJalurTransfer,
            size: 250,
            background: '#ffffff',
            foreground: '#000000'
        });

        modalQR = new bootstrap.Modal(document.getElementById('modalBarcode'));
        modalQR.show();
    }
});

document.getElementById("btnSelesaiBayar").addEventListener("click", function() {
    document.getElementById("formTransaksi").submit();
});
</script>
</body>
</html>