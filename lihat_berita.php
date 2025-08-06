<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Koneksi database
$conn = new mysqli("localhost", "root", "", "silsilah_keluarga");

// Ambil semua berita
$result = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Berita</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #003366;
            color: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        h2 {
            margin: 0;
            font-size: 24px;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .berita-item {
            background-color: white;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: transform 0.2s;
        }

        .berita-item:hover {
            transform: scale(1.01);
        }

        .berita-content {
            padding: 20px;
        }

        .judul {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #003366;
        }

        .tanggal {
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
        }

        .isi {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }

        .berita-item img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .kembali {
            display: inline-block;
            margin: 40px auto 0;
            text-align: center;
            color: white;
            background-color: #0066cc;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .kembali:hover {
            background-color: #004a99;
        }

        @media (max-width: 768px) {
            .judul {
                font-size: 20px;
            }
            .isi {
                font-size: 15px;
            }
            .berita-item img {
                max-height: 250px;
            }
        }

        @media (max-width: 480px) {
            .judul {
                font-size: 18px;
            }
            .isi {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<header>
    <h2>Daftar Berita Dzurriyah</h2>
</header>

<div class="container">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="berita-item">
            <?php if (!empty($row['foto'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" alt="Foto Berita">
            <?php endif; ?>
            <div class="berita-content">
                <div class="judul"><?= htmlspecialchars($row['judul']) ?></div>
                <div class="tanggal"><?= date("d M Y", strtotime($row['tanggal'])) ?></div>
                <div class="isi"><?= nl2br(htmlspecialchars($row['isi'])) ?></div>
            </div>
        </div>
    <?php endwhile; ?>

    <div style="text-align:center;">
        <a class="kembali" href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
