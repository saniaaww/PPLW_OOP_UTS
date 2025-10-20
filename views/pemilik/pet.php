<?php
session_start();
require_once '../../config/Database.php';
require_once '../../controllers/PemilikController.php';

$db = (new Database())->getConnection();
$controller = new PemilikController($db);
$petList = $controller->getPetByPemilik($_SESSION['iduser']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Hewan Peliharaan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffe0f0, #fbd3e9, #fce4ec);
      margin: 0;
      padding: 0;
      color: #6d2c3d;
    }

    .container {
      max-width: 900px;
      margin: 60px auto;
      background: #fff0f6;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      color: #d6336c;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 14px;
      text-align: left;
    }

    thead {
      background: #ffc2d1;
      color: #6d2c3d;
    }

    tbody tr:nth-child(even) {
      background: #ffe5ec;
    }

    tbody tr:hover {
      background: #ffd6e0;
      transition: 0.2s ease;
    }

    .btn-back {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #ffc2d1;
      color: #6d2c3d;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(255, 192, 203, 0.3);
    }

    .btn-back:hover {
      background: #ffb3c6;
      color: #4a1c2f;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🐾 Daftar Hewan Peliharaan</h2>
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Tanggal Lahir</th>
          <th>Warna Tanda</th>
          <th>Jenis Kelamin</th>
          <th>Ras</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $petList->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= $row['tanggal_lahir'] ?></td>
            <td><?= htmlspecialchars($row['warna_tanda']) ?></td>
            <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
            <td><?= htmlspecialchars($row['nama_ras']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <a href="dashboard_pemilik.php" class="btn-back">⬅ Kembali</a>
  </div>
</body>
</html>