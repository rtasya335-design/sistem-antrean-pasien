<?php include 'koneksi.php'; ?>

<form method="GET" action="">
    Masukkan No HP: <input type="text" name="no_hp" required>
    <button type="submit">Cek Nomor Antrean</button>
</form>

<?php
if (isset($_GET['no_hp'])) {
    $no_hp = $_GET['no_hp'];
    $query = $conn->query("
        SELECT a.id_antrean, a.tanggal, p.nama
        FROM antrean a
        JOIN pasien p ON a.id_pasien = p.id_pasien
        WHERE p.no_hp = '$no_hp'
        ORDER BY a.tanggal DESC
        LIMIT 1
    ");

    if ($query->num_rows > 0) {
        $data = $query->fetch_assoc();

        echo "Nama: " . htmlspecialchars($data['nama']) . "<br>";
        echo "Tanggal: " . htmlspecialchars($data['tanggal']) . "<br>";
        echo "Nomor Antrean: <strong>" . intval($data['id_antrean']) . "</strong><br>";
    } else {
        echo "Data tidak ditemukan.";
    }
}
?>
