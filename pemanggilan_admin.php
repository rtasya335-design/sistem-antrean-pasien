<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil antrean pertama yang menunggu
$query = $conn->query("SELECT * FROM antrean WHERE status='menunggu' ORDER BY id_antrean ASC LIMIT 1");
$antrean = $query->fetch_assoc();

if (isset($_POST['panggil']) && $antrean) {
    $id_antrean = $antrean['id_antrean'];
    $conn->query("UPDATE antrean SET status='dipanggil' WHERE id_antrean='$id_antrean'");
    header("Location: pemanggilan.php"); // refresh halaman
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pemanggilan Antrean</title>
    <style>
        body { font-family: Arial; background-color: #3498db; color: white; text-align: center; padding-top: 50px; }
        .box { background: white; color: black; padding: 30px; border-radius: 10px; display: inline-block; min-width: 300px; }
        h1 { font-size: 50px; margin: 0; }
        button { padding: 15px 25px; background: #2980b9; color: white; border: none; border-radius: 5px; font-size: 18px; cursor: pointer; margin-top: 20px; }
        button:hover { background: #1f6693; }
        a { color: white; display: block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Nomor Antrean Dipanggil</h2>
        <?php if ($antrean): ?>
            <h1><?= $antrean['id_antrean']; ?></h1>
            <form method="POST">
                <button type="submit" name="panggil">Panggil</button>
            </form>
        <?php else: ?>
            <h3>Tidak ada antrean yang menunggu</h3>
        <?php endif; ?>
        <a href="dashboard.php">⬅ Kembali ke Dashboard</a>
    </div>
</body>
</html>
