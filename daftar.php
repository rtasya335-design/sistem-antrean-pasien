<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Antrean Pasien</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #a1c4fd, #c2e9fb, #fcb6ce);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.form-container {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(20px);
    padding: 45px 35px;
    border-radius: 25px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
    text-align: center;
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

h2 {
    color: #0d3b66;
    margin-bottom: 30px;
    font-size: 26px;
    letter-spacing: 1px;
}

input[type="text"] {
    width: 100%;
    padding: 14px 18px;
    margin-bottom: 18px;
    border-radius: 15px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.6);
    font-size: 15px;
    transition: all 0.3s ease;
}

input[type="text"]::placeholder {
    color: #555;
    opacity: 0.7;
}

input[type="text"]:focus {
    box-shadow: 0 0 12px rgba(0,149,255,0.6);
    border: 1px solid #00c2ff;
}

button {
    width: 100%;
    padding: 15px;
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, #00c2ff, #006edc);
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

button:hover {
    transform: translateY(-3px) scale(1.02);
    background: linear-gradient(135deg, #006edc, #004bb5);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

button span {
    font-size: 18px;
}

.message {
    margin-top: 20px;
    padding: 12px;
    background-color: #dff0d8;
    color: #3c763d;
    border-radius: 12px;
    text-align: center;
    font-weight: 500;
}
</style>
</head>
<body>

<div class="form-container">
    <h2>🩺 Daftar Antrean Pasien</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="no_bpjs" placeholder="No BPJS">
        <input type="text" name="alamat" placeholder="Alamat">
        <input type="text" name="no_hp" placeholder="No HP">
        <button type="submit" name="daftar"><span>➕</span> Daftar Antrean</button>
    </form>

 <?php
    if (isset($_POST['daftar'])) {
        $nama    = $_POST['nama'];
        $no_bpjs = $_POST['no_bpjs'];
        $alamat  = $_POST['alamat'];
        $no_hp   = $_POST['no_hp'];
        $tanggal = date('Y-m-d');

        // Simpan ke tabel pasien
        $conn->query("INSERT INTO pasien (nama, no_bpjs, alamat, no_hp)
                      VALUES ('$nama', '$no_bpjs', '$alamat', '$no_hp')");

        $id_pasien = $conn->insert_id;

        // Simpan ke tabel antrean
        $conn->query("INSERT INTO antrean (id_pasien, tanggal, status)
                      VALUES ('$id_pasien', '$tanggal', 'menunggu')");

        echo "<script>window.location.href = 'data_antrean.php?id=$id_pasien';</script>";
    }
?>

<div class="extra-links">
    <a href="register_admin.php">📝 Belum punya akun? Daftar</a>
</div>


</body>
</html>
