<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KodeTindakanTerapiController.php';
include_once "menu_kodetindakanterapi.php";

$database = new Database();
$db = $database->getConnection();
$controller = new KodeTindakanTerapiController($db);
$data = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kode Tindakan Terapi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">⚕️ Data Kode Tindakan Terapi</h4>
        </div>
        <div class="card-body">
            <a href="create.php" class="btn btn-success mb-3">➕ Tambah Tindakan Terapi</a>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Deskripsi</th>
                        <th>Kategori</th>
                        <th>Kategori Klinis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $data->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['idkode_tindakan_terapi'] ?></td>
                        <td><?= $row['kode'] ?></td>
                        <td><?= $row['deskripsi_tindakan_terapi'] ?></td>
                        <td><?= $row['nama_kategori'] ?></td>
                        <td><?= $row['nama_kategori_klinis'] ?></td>
                        <td>
                            <a href="update.php?id=<?= $row['idkode_tindakan_terapi'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <a href="delete.php?id=<?= $row['idkode_tindakan_terapi'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">🗑️ Hapus</a>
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
