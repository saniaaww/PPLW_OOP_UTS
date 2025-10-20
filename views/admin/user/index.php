<?php
include_once "../../../config/Database.php";
include_once "../../../models/class.User_OOP.php";
include_once "menu_datauser.php";

$db = (new Database())->getConnection();
$user = new User($db);
$result = $user->read();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">📋 Data User</h4>
      <a href="create.php" class="btn btn-light btn-sm">➕ Tambah User</a>
    </div>
    <div class="card-body">
      <table class="table table-hover table-bordered align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Password (hash)</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['iduser']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><code><?= substr($row['password'],0,20) ?>...</code></td>
            <td>
              <a href="update.php?id=<?= $row['iduser']; ?>" class="btn btn-warning btn-sm">✏ Edit</a>
              <a href="delete.php?id=<?= $row['iduser']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus user ini?')">🗑 Hapus</a>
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
