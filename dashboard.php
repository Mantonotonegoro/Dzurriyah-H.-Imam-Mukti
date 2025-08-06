<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Dzurriyah H. Imam Mukti</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
        }
        .sidebar {
            width: 220px;
            background-color: #151965;
            color: white;
            height: 100vh;
            padding: 20px 15px;
            box-sizing: border-box;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 15px 0;
            padding: 10px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #1f2687;
        }
        .logout {
            margin-top: 30px;
            display: inline-block;
            background-color: #dc3545;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }

        .content {
            flex: 1;
            padding: 40px;
            background-color: #f4f4f4;
        }

        .content h1 {
            color: #0b2fab;
        }

        .content img {
            width: 180px;
            border-radius: 10px;
            margin: 15px 0;
        }

        .content p {
            line-height: 1.8;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="daftar_akun.php">➕ Daftar Akun</a>
        <a href="input_keluarga.php">👨‍👩‍👧‍👦 Input Silsilah</a>
        <a href="input_berita.php">📝 Input Berita</a>
        <a href="lihat_keluarga.php">📁 Lihat Keluarga</a>
        <a href="lihat_berita.php">📰 Lihat Berita</a>
        <a class="logout" href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h1>Selamat datang, admin!</h1>

        <img src="foto_mbah_imam_mukti.jpg" alt="Foto Mbah H. Imam Mukti">

        <h3>Riwayat Hidup Mbah H. Imam Mukti:</h3>
        <p>
            Mbah H. Imam Mukti adalah seorang tokoh masyarakat yang sangat dihormati di lingkungannya.
            Beliau dikenal sebagai sosok yang alim, bijaksana, dan memiliki pengaruh besar dalam pengembangan pendidikan dan dakwah Islam.
            Semasa hidupnya, beliau mendidik anak-anaknya dalam nilai-nilai agama yang kuat, serta turut berperan aktif dalam kegiatan sosial kemasyarakatan.
            Warisan beliau tidak hanya berupa keturunan (dzurriyah) yang banyak, tetapi juga ilmu dan akhlak mulia yang terus dikenang hingga sekarang.
        </p>
        <p>
            Beliau wafat dalam keadaan husnul khatimah dan dimakamkan di desa kelahirannya.
            Keturunan beliau kini tersebar di berbagai daerah, membawa nama baik dan warisan spiritual yang beliau tinggalkan.
        </p>
    </div>
</body>
</html>
