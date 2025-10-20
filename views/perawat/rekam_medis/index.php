<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PerawatController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);
$rekamMedisList = $controller->getAllRekamMedis();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Rekam Medis</title>
  <link rel="stylesheet" href="/PPLW_OOP3/assets/style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #d8f3dc, #b7e4c7, #95d5b2);
      color: #1b4332;
      min-height: 100vh;
    }

    .container {
      max-width: 1000px;
      margin: 60px auto;
      background: #ffffff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #1b4332;
      font-size: 1.8rem;
      margin-bottom: 20px;
    }

    .btn-primary {
      display: inline-block;
      background: linear-gradient(135deg, #74c69d, #52b788);
      color: white;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #52b788, #40916c);
      transform: translateY(-2px);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
    }

    thead {
      background: #b7e4c7;
      color: #1b4332;
    }

    tbody tr:nth-child(even) {
      background: #f6fff8;
    }

    tbody tr:hover {
      background: #e9f5ec;
      transition: 0.2s;
    }

    a {
      text-decoration: none;
      font-weight: 500;
      color: #1b4332;
    }

    a:hover {
      color: #40916c;
    }

    td a {
      margin-right: 6px;
    }

    .actions {
      text-align: center;
    }

  </style>
</head>
<body>
  <div class="container">
    <h2>📋 Data Rekam Medis</h2>
    <a href="create.php" class="btn-primary">+ Tambah Rekam Medis</a><br><br>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Anamnesa</th>
          <th>Temuan Klinis</th>
          <th>Diagnosa</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $rekamMedisList->fetch_assoc()): ?>
          <tr>
            <td><?= $row['idrekam_medis'] ?></td>
            <td><?= htmlspecialchars($row['anamnesa']) ?></td>
            <td><?= htmlspecialchars($row['temuan_klinis']) ?></td>
            <td><?= htmlspecialchars($row['diagnosa']) ?></td>
            <td class="actions">
              <a href="edit.php?id=<?= $row['idrekam_medis'] ?>">✏️Edit</a>
              <a href="delete.php?id=<?= $row['idrekam_medis'] ?>" onclick="return confirm('Yakin hapus data ini?')">🗑️Delete</a>
              <a href="detail.php?id=<?= $row['idrekam_medis'] ?>">🔍Detail</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
