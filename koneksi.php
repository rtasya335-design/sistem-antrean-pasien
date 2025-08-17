<?php
// ============================================
// Koneksi ke Database MySQL
// ============================================

// Konfigurasi koneksi
$host = "localhost";      // Host database
$user = "root";           // Username MySQL (default XAMPP)
$pass = "";               // Password MySQL (default XAMPP kosong)
$db   = "antrean_pasien"; // Nama database

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("⚠️ Koneksi gagal: " . $conn->connect_error);
}

// Jika berhasil, koneksi siap digunakan
// echo "✅ Koneksi berhasil!";
?>
