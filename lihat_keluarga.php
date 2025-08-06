<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Ambil data untuk dropdown bani
$bani_query = $koneksi->query("SELECT DISTINCT bani FROM anggota_keluarga");
$banis = [];
while ($row = $bani_query->fetch_assoc()) {
    $banis[] = $row['bani'];
}

// Pencarian dan filter
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$filter_bani = isset($_GET['filter_bani']) ? $_GET['filter_bani'] : '';

$sql = "SELECT * FROM anggota_keluarga WHERE 1";

if (!empty($cari)) {
    $sql .= " AND nama LIKE '%$cari%'";
}

if (!empty($filter_bani)) {
    $sql .= " AND bani = '$filter_bani'";
}

$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lihat Keluarga</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f7fa;
        }

        h1 {
            text-align: center;
            color: #003366;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="text"], select {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 200px;
        }

        input[type="submit"], .reset-btn {
            padding: 8px 15px;
            border: none;
            background-color: #003366;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover, .reset-btn:hover {
            background-color: #00509e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #fff;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #003366;
            color: white;
        }

        .action-links a {
            margin-right: 10px;
            color: #00509e;
            text-decoration: none;
            font-weight: bold;
        }

        .action-links a:hover {
            color: #003366;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            color: #00509e;
        }

        .back-link:hover {
            color: #003366;
        }

        @media screen and (max-width: 768px) {
            input[type="text"], select {
                width: 100%;
                margin: 5px 0;
            }

            form {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<h1>Daftar Anggota Keluarga</h1>

<form method="GET" action="">
    <input type="text" name="cari" placeholder="Cari nama..." value="<?= htmlspecialchars($cari) ?>">
    
    <select name="filter_bani">
        <option value="">-- Filter Bani --</option>
        <?php foreach ($banis as $bani): ?>
            <option value="<?= htmlspecialchars($bani) ?>" <?= $filter_bani == $bani ? 'selected' : '' ?>>
                <?= htmlspecialchars($bani) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="Cari / Filter">
    <a class="reset-btn" href="lihat_keluarga.php">Reset</a>
</form>

<table>
    <tr>
        <th>Bani</th>
        <th>Nama</th>
        <th>Anak</th>
        <th>Cucu</th>
        <th>Cicit</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['bani']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['anak']) ?></td>
        <td><?= htmlspecialchars($row['cucu']) ?></td>
        <td><?= htmlspecialchars($row['cicit']) ?></td>
        <td class="action-links">
            <a href="edit_keluarga.php?id=<?= $row['id'] ?>">Edit</a>
            <a href="hapus_keluarga.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<a class="back-link" href="dashboard.php">⬅ Kembali ke Dashboard</a>

</body>
</html>
