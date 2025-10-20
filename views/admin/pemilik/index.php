<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PemilikController.php';
include "menu_pemilik.php";

$database = new Database();
$db = $database->getConnection();
$controller = new PemilikController($db);
$pemiliks = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pemilik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">📋 Daftar Pemilik</h4>
      <a href="create.php" class="btn btn-light btn-sm">+ Tambah Pemilik</a>
    </div>
    <div class="card-body">
      <table class="table table-hover table-bordered align-middle">
        <thead class="table-success">
          <tr class="text-center">
            <th>ID</th>
            <th>No WhatsApp</th>
            <th>Alamat</th>
            <th>Nama User</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $pemiliks->fetch_assoc()): ?>
          <tr>
            <td class="text-center"><?= $row['idpemilik'] ?></td>
            <td><?= htmlspecialchars($row['no_wa']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
           
            <td class="text-center">
              <a href="update.php?id=<?= $row['idpemilik'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
              <a href="delete.php?id=<?= $row['idpemilik'] ?>" 
                 onclick="return confirm('Yakin hapus data ini?')" 
                 class="btn btn-danger btn-sm">🗑️ Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
