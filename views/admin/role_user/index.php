<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';
include "menu_datarole.php";

$database = new Database();
$db = $database->getConnection();
$controller = new RoleUserController($db);
$role = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Role User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4>📋 Manajemen Role User</h4>
            <a href="create.php" class="btn btn-light btn-sm">+ Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary">
                    <tr class="text-center">
                        <th>ID</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $role->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $row['idrole_user'] ?></td>
                        <td><?= htmlspecialchars($row['nama_user']) ?></td>
                        <td><?= htmlspecialchars($row['nama_role']) ?></td>
                        <td class="text-center">
                            <?= $row['status'] == 1 ? "<span class='badge bg-success'>Aktif</span>" : "<span class='badge bg-danger'>Nonaktif</span>" ?>
                        </td>
                        <td class="text-center">
                            <a href="update.php?id=<?= $row['idrole_user'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <a href="delete.php?id=<?= $row['idrole_user'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus?')">🗑️</a>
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
