<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bani = $_POST['bani'];
    $nama = $_POST['nama'];
    $anak = $_POST['anak'];
    $cucu = $_POST['cucu'];
    $cicit = $_POST['cicit'];

    $query = "INSERT INTO anggota_keluarga (bani, nama, anak, cucu, cicit) VALUES (?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sssss", $bani, $nama, $anak, $cucu, $cicit);

    if ($stmt->execute()) {
        $sukses = "Data berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan data.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Silsilah Keluarga</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 480px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #003366;
        }

        label {
            font-weight: 500;
            display: block;
            margin-bottom: 5px;
            margin-top: 15px;
        }

        input[type="text"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            font-size: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #003366;
            color: white;
            border: none;
            margin-top: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #00509e;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            text-decoration: none;
            color: #003366;
            font-weight: bold;
        }

        .back a:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .container {
                margin: 30px 15px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Input Data Keluarga</h1>

        <?php if (isset($sukses)) echo "<div class='alert success'>$sukses</div>"; ?>
        <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

        <form action="" method="POST">
            <label for="bani">Bani:</label>
            <input type="text" name="bani" id="bani" required>

            <label for="nama">Nama:</label>
            <input type="text" name="nama" id="nama" required>

            <label for="anak">Anak:</label>
            <input type="text" name="anak" id="anak">

            <label for="cucu">Cucu:</label>
            <input type="text" name="cucu" id="cucu">

            <label for="cicit">Cicit:</label>
            <input type="text" name="cicit" id="cicit">

            <input type="submit" value="Simpan">
        </form>

        <div class="back">
            <a href="dashboard.php">⬅ Kembali ke Dashboard</a>
        </div>
    </div>

</body>
</html>
