<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("
    SELECT a.id_antrean, p.nama, p.alamat, p.no_hp, a.tanggal, a.status
    FROM antrean a
    JOIN pasien p ON a.id_pasien = p.id_pasien
    ORDER BY a.tanggal ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Antrean</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #a8edea, #fed6e3);
    padding: 30px;
    margin: 0;
    color: #333;
}

h2 {
    text-align: center;
    color: #0d3b66;
    margin-bottom: 20px;
}

a.kembali {
    display: inline-block;
    margin: 10px 10px 20px 0;
    padding: 10px 18px;
    background: #2980b9;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
a.kembali:hover { background: #006edc; }

a.kelola {
    background: #27ae60;
}
a.kelola:hover { background: #1e874b; }

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    background: white;
}

th, td {
    padding: 14px 12px;
    text-align: left;
    font-size: 14px;
}

th {
    background: #00c2ff;
    color: white;
    font-weight: 600;
    text-transform: uppercase;
}

tr:nth-child(even) td {
    background: #f7fbff;
}

tr:hover td {
    background: #e0f0ff;
    transition: 0.3s;
}

.status {
    padding: 5px 10px;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    font-size: 13px;
}

.menunggu { background: #f39c12; }
.dipanggil { background: #3498db; }
.selesai { background: #27ae60; }

@media (max-width: 768px) {
    th, td { font-size: 13px; padding: 10px 8px; }
    .status { font-size: 12px; padding: 4px 8px; }
}
</style>
</head>
<body>

<h2>Data Antrean Pasien</h2>
<a class="kembali" href="dashboard_admin.php">⬅ Kembali ke Dashboard</a>
<a class="kembali kelola" href="kelola_antrean.php">✏ Kelola Antrean</a>

<div class="table-container">
<table>
    <tr>
        <th>No</th>
        <th>Nama Pasien</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>
    <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['alamat']) ?></td>
        <td><?= htmlspecialchars($row['no_hp']) ?></td>
        <td><?= htmlspecialchars($row['tanggal']) ?></td>
        <td>
            <span class="status <?= strtolower($row['status']) ?>">
                <?= htmlspecialchars($row['status']) ?>
            </span>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

</body>
</html>
