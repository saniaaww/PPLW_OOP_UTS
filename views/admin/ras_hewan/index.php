<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RasHewanController.php';
include "menu_rashewan.php";

$database = new Database();
$db = $database->getConnection();           // <-- pastikan $db dibuat di sini
$controller = new RasHewanController($db);
$rows = $controller->index();               // mysqli_result
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Daftar Ras Hewan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">🐶 Daftar Ras Hewan</h4>
      <a href="create.php" class="btn btn-light btn-sm">+ Tambah Ras</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
          <thead class="table-success text-center">
            <tr>
              <th>ID</th>
              <th>Nama Ras</th>
              <th>Jenis Hewan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows && $rows->num_rows): ?>
              <?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                  <td class="text-center"><?= $r['idras_hewan'] ?></td>
                  <td><?= htmlspecialchars($r['nama_ras']) ?></td>
                  <td><?= htmlspecialchars($r['nama_jenis_hewan']) ?></td>
                  <td class="text-center">
                    <a href="update.php?id=<?= $r['idras_hewan'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="delete.php?id=<?= $r['idras_hewan'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
