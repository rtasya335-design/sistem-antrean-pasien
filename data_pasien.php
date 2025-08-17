<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Hapus pasien
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $cek = $conn->query("SELECT 1 FROM antrean WHERE id_pasien = $id AND status = 'menunggu' LIMIT 1");

    if ($cek && $cek->num_rows > 0) {
        echo "<script>alert('Pasien tidak bisa dihapus karena masih dalam antrean menunggu!'); window.location='data_pasien.php';</script>";
        exit;
    }

    $conn->query("DELETE FROM antrean WHERE id_pasien = $id");

    if ($conn->query("DELETE FROM pasien WHERE id_pasien = $id")) {
        echo "<script>alert('Pasien berhasil dihapus'); window.location='data_pasien.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pasien: " . addslashes($conn->error) . "'); window.location='data_pasien.php';</script>";
    }
    exit;
}

// Ambil semua data pasien + status antrean terakhir
$result = $conn->query("
    SELECT 
        p.id_pasien, p.nama, p.alamat, p.no_bpjs, p.no_hp,
        COALESCE(a.status, '-') AS status
    FROM pasien p
    LEFT JOIN antrean a 
        ON p.id_pasien = a.id_pasien 
        AND a.id_antrean = (
            SELECT id_antrean 
            FROM antrean 
            WHERE id_pasien = p.id_pasien 
            ORDER BY id_antrean DESC 
            LIMIT 1
        )
    ORDER BY p.id_pasien DESC
");

if ($result === false) {
    die("Error mengambil data pasien: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 30px;
            background: linear-gradient(135deg, #a8edea, #fed6e3);
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: #0d3b66;
        }

        a.kembali {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 18px;
            background: #00c2ff;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        a.kembali:hover {
            background: #006edc;
        }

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
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #00c2ff;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) td {
            background: #f7fbff;
        }

        tr:hover td {
            background: #e0f0ff;
            transition: 0.3s;
        }

        a.hapus {
            background: #e74c3c;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        a.hapus:hover {
            background: #c0392b;
        }

        .status-menunggu {
            color: #e67e22;
            font-weight: 600;
        }

        .status-selesai {
            color: #27ae60;
            font-weight: 600;
        }
    </style>
</head>
<body>

<h2>Data Pasien</h2>
<a class="kembali" href="dashboard_admin.php">⬅ Kembali ke Dashboard</a>

<div class="table-container">
<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No BPJS</th>
        <th>No HP</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_pasien'] ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['alamat']) ?></td>
        <td><?= htmlspecialchars($row['no_bpjs']) ?></td>
        <td><?= htmlspecialchars($row['no_hp']) ?></td>
        <td>
            <?php if ($row['status'] === 'menunggu'): ?>
                <span class="status-menunggu">Menunggu</span>
            <?php elseif ($row['status'] === '-'): ?>
                Tidak Ada Antrean
            <?php else: ?>
                <span class="status-selesai"><?= htmlspecialchars($row['status']) ?></span>
            <?php endif; ?>
        </td>
        <td>
            <?php if ($row['status'] === 'menunggu'): ?>
                <span style="color:#aaa;">(Tidak bisa hapus)</span>
            <?php else: ?>
                <a class="hapus" href="data_pasien.php?hapus=<?= $row['id_pasien'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

</body>
</html>
