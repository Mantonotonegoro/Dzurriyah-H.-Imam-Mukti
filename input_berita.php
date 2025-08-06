<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Koneksi database
$conn = new mysqli("localhost", "root", "", "silsilah_keluarga");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST["judul"];
    $isi = $_POST["isi"];
    $tanggal = $_POST["tanggal"];

    // Upload foto
    $foto_nama = $_FILES["foto"]["name"];
    $foto_tmp = $_FILES["foto"]["tmp_name"];
    $foto_folder = "uploads/" . $foto_nama;

    // Buat folder uploads jika belum ada
    if (!file_exists("uploads")) {
        mkdir("uploads", 0777, true);
    }

    if (move_uploaded_file($foto_tmp, $foto_folder)) {
        // Simpan data ke database
        $stmt = $conn->prepare("INSERT INTO berita (judul, isi, tanggal, foto) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $isi, $tanggal, $foto_nama);
        if ($stmt->execute()) {
            echo "<script>alert('Berita berhasil disimpan!'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<p>Gagal menyimpan berita: " . $conn->error . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p>Gagal mengupload foto.</p>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Berita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .form-container {
            background-color: white;
            padding: 20px;
            width: 500px;
            margin: auto;
            box-shadow: 0 0 10px #ccc;
            border-radius: 5px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type=text], textarea, input[type=date], input[type=file] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type=submit] {
            background-color: #0066cc;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        input[type=submit]:hover {
            background-color: #004999;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0066cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Input Berita Baru</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="judul">Judul Berita:</label>
        <input type="text" name="judul" id="judul" required>

        <label for="isi">Isi Berita:</label>
        <textarea name="isi" id="isi" rows="6" required></textarea>

        <label for="tanggal">Tanggal:</label>
        <input type="date" name="tanggal" id="tanggal" required>

        <label for="foto">Upload Foto:</label>
        <input type="file" name="foto" id="foto" accept="image/*" required>

        <input type="submit" value="Simpan Berita">
    </form>
    <a href="dashboard.php">← Kembali ke Dashboard</a>
</div>

</body>
</html>
