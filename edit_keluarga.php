<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: lihat_keluarga.php");
    exit();
}

$id = $_GET['id'];
$query = $koneksi->prepare("SELECT * FROM anggota_keluarga WHERE id=?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bani = $_POST['bani'];
    $nama = $_POST['nama'];
    $anak = $_POST['anak'];
    $cucu = $_POST['cucu'];
    $cicit = $_POST['cicit'];

    $update = $koneksi->prepare("UPDATE anggota_keluarga SET bani=?, nama=?, anak=?, cucu=?, cicit=? WHERE id=?");
    $update->bind_param("sssssi", $bani, $nama, $anak, $cucu, $cicit, $id);

    if ($update->execute()) {
        header("Location: lihat_keluarga.php");
    } else {
        echo "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Keluarga</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            background: #fff;
            margin: 50px auto;
            padding: 30px 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 25px;
            color: #003366;
            text-align: center;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #333;
        }

        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #003366;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #00509e;
        }

        a {
            text-decoration: none;
            color: #00509e;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }

        a:hover {
            color: #003366;
        }

        @media screen and (max-width: 600px) {
            .container {
                padding: 20px;
                margin: 20px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Data Keluarga</h1>
    <form method="POST">
        <label>Bani:</label>
        <input type="text" name="bani" value="<?= htmlspecialchars($data['bani']) ?>" required>

        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

        <label>Anak:</label>
        <input type="text" name="anak" value="<?= htmlspecialchars($data['anak']) ?>">

        <label>Cucu:</label>
        <input type="text" name="cucu" value="<?= htmlspecialchars($data['cucu']) ?>">

        <label>Cicit:</label>
        <input type="text" name="cicit" value="<?= htmlspecialchars($data['cicit']) ?>">

        <input type="submit" value="Simpan Perubahan">
    </form>
    <a href="lihat_keluarga.php">⬅ Kembali ke Daftar Keluarga</a>
</div>

</body>
</html>
