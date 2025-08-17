<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemanggilan Antrean</title>
    <style>
        body {
            background: linear-gradient(to bottom, #2980b9, #3498db);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .container {
            background-color: white;
            margin-top: 60px;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
            width: 90%;
            max-width: 800px;
        }

        h3 {
            text-align: center;
            color: #2980b9;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #2980b9;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f5faff;
        }

        a {
            color: #2980b9;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Daftar Antrean Hari Ini</h3>
    <table>
        <tr><th>Nama</th><th>Status</th><th>Aksi</th></tr>

        <?php
        $tanggal = date('Y-m-d');
        $query = $conn->query("
            SELECT a.id_antrean, p.nama, a.status
            FROM antrean a
            JOIN pasien p ON a.id_pasien = p.id_pasien
            WHERE a.tanggal = '$tanggal'
            ORDER BY a.id_antrean ASC
        ");

        while ($row = $query->fetch_assoc()) {
            echo "<tr>
                <td>{$row['nama']}</td>
                <td>{$row['status']}</td>
                <td class='actions'>
                    <a href='?panggil={$row['id_antrean']}'>Panggil</a> |
                    <a href='?selesai={$row['id_antrean']}'>Selesai</a>
                </td>
            </tr>";
        }

        // Proses panggil
        if (isset($_GET['panggil'])) {
            $id = $_GET['panggil'];
            $conn->query("UPDATE antrean SET status='dipanggil' WHERE id_antrean=$id");
            header("Location: pemanggilan.php");
            exit;
        }

        // Proses selesai
        if (isset($_GET['selesai'])) {
            $id = $_GET['selesai'];
            $conn->query("UPDATE antrean SET status='selesai' WHERE id_antrean=$id");
            header("Location: pemanggilan.php");
            exit;
        }
        ?>
    </table>
</div>

</body>
</html>
