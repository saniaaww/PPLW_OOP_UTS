<?php
session_start();
require_once '../../config/Database.php';
require_once '../../controllers/PemilikController.php';

$db = (new Database())->getConnection();
$controller = new PemilikController($db);
$rekamList = $controller->getRekamMedisByPemilik($_SESSION['iduser']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rekam Medis</title>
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
      max-width: 1000px;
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

    a {
      text-decoration: none;
      font-weight: 600;
      color: #d6336c;
    }

    a:hover {
      color: #4a1c2f;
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
    <h2>🩺 Rekam Medis</h2>
    <table>
      <thead>
        <tr>
          <th>Nama Hewan</th>
          <th>Waktu Daftar</th>
          <th>Anamnesa</th>
          <th>Diagnosa</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $rekamList->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_pet']) ?></td>
            <td><?= !empty($row['waktu_daftar']) ? date('d M Y H:i', strtotime($row['waktu_daftar'])) : '—' ?></td>
            <td><?= htmlspecialchars($row['anamnesa']) ?></td>
            <td><?= htmlspecialchars($row['diagnosa']) ?></td>
            <td><a href="detail.php?id=<?= $row['idrekam_medis'] ?>">🔍 Detail</a></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <a href="dashboard_pemilik.php" class="btn-back">⬅ Kembali</a>
  </div>
</body>
</html>