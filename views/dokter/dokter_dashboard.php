<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: ../../auth/login_OOP.php");
    exit;
}

require_once '../../config/Database.php';
require_once '../../controllers/DokterController.php';

$db = (new Database())->getConnection();
$controller = new DokterController($db);
$rekamMedisList = $controller->getAllRekamMedis();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Dokter</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #cce5ff, #d6eaff, #e3f2fd);
      color: #2c3e50;
      min-height: 100vh;
    }

    .navbar {
      background: linear-gradient(90deg, #a2d2ff, #bde0fe);
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar img {
      height: 60px;
    }

    .navbar a {
      color: #2c3e50;
      text-decoration: none;
      font-weight: 600;
      padding: 10px 20px;
      background: #d0f0fd;
      border-radius: 12px;
      transition: 0.3s ease;
    }

    .navbar a:hover {
      background: #bde0fe;
      color: #1e3a5f;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      color: #1e3a5f;
      margin-bottom: 25px;
    }

    .welcome {
      text-align: center;
      margin-bottom: 30px;
      font-size: 1.1rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 14px 16px;
      text-align: left;
    }

    thead {
      background: #caf0f8;
      color: #1e3a5f;
    }

    tbody tr:nth-child(even) {
      background: #f1f9ff;
    }

    tbody tr:hover {
      background: #e0f7ff;
      transition: 0.2s ease;
    }

    .actions {
      text-align: center;
    }

    .actions a {
      text-decoration: none;
      font-size: 1.2rem;
      color: #0077b6;
      transition: 0.2s ease;
    }

    .actions a:hover {
      color: #023e8a;
    }
  </style>
</head>
<body>

  <div class="navbar">
    <img src="../../gambar/Logo UNAIR BIRU.png" alt="Logo UNAIR">
    <a href="../../auth/logout.php">Logout</a>
  </div>

  <div class="container">
    <?php if (isset($_SESSION['user']['nama_role'])): ?>
      <div class="welcome">
        Halo, <strong><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Pengguna') ?> 👋</strong><br>
        Selamat datang di halaman <strong><?= htmlspecialchars($_SESSION['user']['nama_role']) ?></strong>
      <h2>📋 Data Rekam Medis</h2>
      </div>
    <?php endif; ?>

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
              <a href="detail.php?id=<?= $row['idrekam_medis'] ?>">🔍</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>