<<?php
// Halaman index sebelum login - Kasir Minimarket (tema soft pink)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Minimarket - Selamat Datang</title>
    <style>
        /* GLOBAL */
        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            background: #F8BBD0; /* soft pink gradient */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        /* CARD UTAMA */
        .card {
            background: #fff;
            padding: 50px 40px;
            border-radius: 18px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            text-align: center;
            width: 90%;
            max-width: 420px;
            animation: fadeIn 1s ease-in-out;
        }

        .card h1 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #D81B60; /* soft pink text */
        }

        .card p {
            font-size: 15px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* BUTTON LOGIN */
        .btn-login {
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #F48FB1; /* soft pink button */
            color: #fff;
            box-shadow: 0 4px 10px rgba(244,143,177,0.4);
            display: inline-block;
        }

        /* FOOTER */
        footer {
            margin-top: 25px;
            font-size: 13px;
            color: #999;
        }

        /* ANIMASI */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="card">
        <h1> Kasir Minimarket</h1>
        <p>Selamat datang di aplikasi kasir minimarket.<br>
           Silakan login untuk melanjutkan.</p>

        <a href="login.php" class="btn-login">Login</a>

        <footer>
            <p>&copy; 2026 kasir minimarket | All Rights Reserved</p>
        </footer>
    </div>
</body>
</html>