<?php
include 'koneksi.php';

// Tandai antrean selesai
if (isset($_GET['selesai'])) {
    $id_antrean = (int) $_GET['selesai'];
    $conn->query("UPDATE antrean SET status='selesai' WHERE id_antrean=$id_antrean");
    header("Location: daftar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nomor Antrean</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #89f7fe, #66a6ff);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(20px);
    padding: 40px 30px;
    border-radius: 25px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    text-align: center;
    width: 100%;
    max-width: 400px;
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

h2 {
    color: #0d3b66;
    font-size: 28px;
    margin-bottom: 25px;
}

.nomor {
    font-size: 90px;
    font-weight: 700;
    background: linear-gradient(135deg, #ff7e5f, #feb47b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 20px;
}

.note, .contact {
    margin-top: 20px;
    padding: 18px;
    border-radius: 15px;
    text-align: left;
    font-size: 14px;
    line-height: 1.5;
}

.note {
    background: rgba(255,255,255,0.25);
    border-left: 6px solid #3498db;
}

.contact {
    background: rgba(255,255,255,0.25);
    border-left: 6px solid #f39c12;
}

.contact a {
    color: #0d3b66;
    text-decoration: none;
    font-weight: 500;
}

.contact a:hover {
    text-decoration: underline;
}

.btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-kembali {
    background: linear-gradient(135deg, #2980b9, #3498db);
    color: white;
    margin-right: 10px;
}

.btn-kembali:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

.btn-selesai {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
}

.btn-selesai:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

</style>
</head>
<body>

<div class="container">
    <h2>Nomor Antrean Anda</h2>

    <?php
    $id_antrean = null;
    if (isset($_GET['id'])) {
        $id_pasien = $_GET['id'];

        $query = $conn->query("
            SELECT id_antrean
            FROM antrean
            WHERE id_pasien = '$id_pasien'
            ORDER BY id_antrean DESC
            LIMIT 1
        ");

        if ($row = $query->fetch_assoc()) {
            $id_antrean = $row['id_antrean'];
            echo "<div class='nomor'>" . intval($row['id_antrean']) . "</div>";
        } else {
            echo "<div class='nomor'>-</div>";
        }
    } else {
        echo "<div class='nomor'>-</div>";
    }
    ?>

    <div class="note">
        ⏰ <strong>Catatan:</strong> Harap datang sebelum waktu yang ditentukan agar tidak kehilangan giliran antrean.
    </div>

    <div class="contact">
        📞 <strong>Kontak Layanan:</strong><br>
        WhatsApp: <a href="https://wa.me/6281234567890" target="_blank">+62 812-3456-7890</a><br>
        Telepon: (021) 123-4567
    </div>

    <?php if ($id_antrean): ?>
        <a href="?selesai=<?= $id_antrean ?>" class="btn btn-selesai" onclick="return confirm('Tandai antrean selesai?')">✔ Selesai</a>
        <a href="daftar.php" class="btn btn-kembali">🏠 Kembali</a>
    <?php endif; ?>
</div>

</body>
</html>
