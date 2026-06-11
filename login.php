<?php
session_start();

// Akun contoh (nanti bisa diganti dari database)
$valid_user = 'berempat';
$valid_pass = '112233';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === $valid_user && $pass === $valid_pass) {
        $_SESSION['kasir_logged_in'] = true;
        header('Location:beranda.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Kasir Minimarket</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            background: #F8BBD0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .card {
            background: #fff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            text-align: center;
            width: 90%;
            max-width: 380px;
        }
        .card h1 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #D81B60;
        }
        .input-group {
            margin-bottom: 18px;
            text-align: left;
        }
        .input-group label {
            font-size: 14px;
            color: #555;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #F8BBD0;
            border-radius: 10px;
            margin-top: 5px;
            font-size: 14px;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 15px;
            border: none;
            cursor: pointer;
            background: #F48FB1;
            color: #fff;
            box-shadow: 0 4px 10px rgba(244,143,177,0.4);
            transition: all 0.3s ease;
        }
        .error {
            color: red;
            margin-bottom: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login Kasir</h1>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="text" name="username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</body>
</html>