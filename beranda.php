<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda Kasir Minimarket</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #ffeaf3;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Header */
    header {
      background-color: #F48FB1;
      padding: 20px;
      text-align: center;
      color: white;
      font-size: 28px;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    header span {
      color: #ffeaf3;
    }

    /* Menu navigasi atas */
    nav {
      display: flex;
      justify-content: center;
      background-color: #f7d1deff;
      padding: 10px 0;
      gap: 15px;
      flex-wrap: wrap;
    }

    nav a {
      text-decoration: none;
      color: #333;
      background: white;
      padding: 10px 20px;
      border-radius: 25px;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      background-color: #ff89aa;
      color: white;
    }

    /* Konten utama */
    .main-content {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px 20px;
    }

    .welcome-box {
      max-width: 600px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 25px;
      padding: 40px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      animation: fadeIn 1s ease;
    }

    .welcome-box h1 {
      font-size: 32px;
      color: #ff4b87;
      margin-bottom: 10px;
    }

    .welcome-box p {
      font-size: 16px;
      color: #555;
      line-height: 1.6;
    }


    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
      100% { transform: translateY(0); }
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    /* Footer */
    footer {
      background-color: #F48FB1;
      text-align: center;
      padding: 10px;
      color: white;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    Kasir <span>Minimarket</span> 
  </header>

  <!-- Menu Navigasi -->
  <nav>
    <a href="dataproduk.php">✨ Data Produk</a>
    <a href="transaksi.php">🛍️ Transaksi</a>
    <a href="riwayat.php">📜 Riwayat</a>
    <a href="laporan.php">📊 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
    <a href="laporanlabarugi.php" class="btn" style="background-color: #ff74b1; color: white; font-weight: bold; border-radius: 10px;">
    📊 Laporan Laba Rugi
</a>  
  </nav>

  <!-- Konten Utama -->
  <div class="main-content">
    <div class="welcome-box">
      <h1> Selamat Datang di Aplikasi Kasir minimarket</h1>
      <p>
        Kelola produk, transaksi, dan laporan dengan mudah dan cepat<br>
        Belanja lebih mudah, bayar lebih cepat
      </p>
    </div>
  </div>

  <!-- Footer -->
  <footer>
   2026 kasir minimarket | All Rights Reserved
  </footer>

  <script>
    const bunny = document.getElementById('bunny');
    bunny.addEventListener('click', () => {
      bunny.style.transform = 'translateY(-30px) rotate(-10deg)';
      setTimeout(() => {
        bunny.style.transform = 'translateY(0) rotate(0deg)';
      }, 500);
    });
  </script>
</body>
</html>