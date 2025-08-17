<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin Puskesmas</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #a8edea, #fed6e3); /* gradient biru muda ke pink lembut */
    min-height: 100vh;
    color: #333;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 100px;
    overflow-x: hidden;
}

header {
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 10;
    background: rgba(255,255,255,0.85);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
}

header h1 {
    font-size: 24px;
    color: #2c8ac6;
    font-weight: 600;
}

header a {
    background: linear-gradient(135deg, #00c2ff, #006edc);
    color: white;
    padding: 10px 20px;
    border-radius: 12px;
    text-decoration: none;
    transition: 0.3s;
}

header a:hover {
    transform: scale(1.05);
}

.container {
    max-width: 900px;
    width: 90%;
    text-align: center;
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

.container h2 {
    font-size: 28px;
    color: #0d3b66;
    margin-bottom: 12px;
}

.container p {
    color: #555;
    margin-bottom: 40px;
    font-size: 16px;
}

.menu {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 25px;
}

.menu a {
    background: white;
    padding: 25px 20px;
    width: 220px;
    border-radius: 25px;
    text-decoration: none;
    color: #2c8ac6;
    font-weight: 600;
    font-size: 16px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.menu a span {
    font-size: 36px;
    margin-bottom: 12px;
}

.menu a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 4px;
    background: #00c2ff;
    border-radius: 2px;
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.menu a:hover {
    transform: translateY(-7px) scale(1.05);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

.menu a:hover::after {
    width: 60%;
}

/* Tombol Halaman Awal lebih menonjol */
.menu a.home-btn {
    background: linear-gradient(135deg, #00c2ff, #006edc);
    color: white;
}

.menu a.home-btn span {
    font-size: 32px;
}

.menu a.home-btn:hover {
    transform: translateY(-7px) scale(1.05);
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
}
</style>
</head>
<body>

<header>
    <h1>📊 Dashboard</h1>
    <a href="logout.php">🚪 Logout</a>
</header>

<div class="container">
    <h2>Selamat Datang, <?php ($nama_admin); ?>! 👋</h2>
    <p>Anda berhasil login ke sistem Puskesmas.</p>

    <div class="menu">
        <a href="data_pasien.php">
            <span>🧾</span>
            Kelola Data Pasien
        </a>
        <a href="kelola_antrean.php">
            <span>📋</span>
            Kelola Antrean
        </a>
        <a href="admin.php" class="home-btn">
            <span>🏠</span>
            Halaman Awal
        </a>
    </div>
</div>

</body>
</html>
