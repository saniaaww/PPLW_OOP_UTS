<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/JenisHewanController.php';
include "menu_jenishewan.php";

$database = new Database();
$db = $database->getConnection();
$controller = new JenisHewanController($db);
$hewan = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jenis Hewan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">🐾 Daftar Jenis Hewan</h4>
            <a href="create.php" class="btn btn-light btn-sm">+ Tambah Jenis Hewan</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-success">
                    <tr class="text-center">
                        <th>ID</th>
                        <th>Nama Jenis Hewan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $hewan->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $row['idjenis_hewan'] ?></td>
                        <td><?= htmlspecialchars($row['nama_jenis_hewan']) ?></td>
                        <td class="text-center">
                            <a href="update.php?id=<?= $row['idjenis_hewan'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <a href="delete.php?id=<?= $row['idjenis_hewan'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus jenis hewan ini?')">🗑️ Hapus</a>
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
