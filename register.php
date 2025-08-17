<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if ($password !== $confirm) {
        $error = "❌ Password dan Konfirmasi Password tidak sama!";
    } else {
        // Cek apakah username sudah ada
        $check = "SELECT * FROM admin WHERE username='$username'";
        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            $error = "⚠️ Username sudah digunakan!";
        } else {
            // Simpan dengan MD5 (sebaiknya pakai password_hash untuk keamanan lebih)
            $sql = "INSERT INTO admin (username, password) VALUES ('$username', MD5('$password'))";
            if ($conn->query($sql) === TRUE) {
                $success = "✅ Pendaftaran berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $error = "❌ Terjadi kesalahan: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .register-box h2 {
            margin-bottom: 20px;
            color: #2980b9;
        }
        .register-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        .register-box button {
            width: 100%;
            padding: 10px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .register-box button:hover {
            background: #1f6693;
        }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
        .success { color: green; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>📝 Daftar Admin</h2>
        <?php
            if (!empty($error)) echo "<div class='error'>$error</div>";
            if (!empty($success)) echo "<div class='success'>$success</div>";
        ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit">Daftar</button>
        </form>
        <div style="margin-top: 10px; font-size: 14px;">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>
