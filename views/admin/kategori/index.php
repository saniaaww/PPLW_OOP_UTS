<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KategoriController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KategoriController($db);
$data = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📂 Data Kategori</h4>
        </div>
        <div class="card-body">
            <a href="create.php" class="btn btn-success mb-3">➕ Tambah Kategori</a>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $data->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['idkategori'] ?></td>
                        <td><?= $row['nama_kategori'] ?></td>
                        <td>
                            <a href="update.php?id=<?= $row['idkategori'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <a href="delete.php?id=<?= $row['idkategori'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kategori ini?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
