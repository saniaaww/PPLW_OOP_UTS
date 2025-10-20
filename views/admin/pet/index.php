<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PetController.php';
include_once "menu_datapet.php";

$database = new Database();
$db = $database->getConnection();
$controller = new PetController($db);
$pets = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4 class="mb-0">📋 Data Pet</h4>
            <a href="create.php" class="btn btn-success">+ Tambah Pet</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Tgl Lahir</th>
                        <th>Warna Tanda</th>
                        <th>Jenis Kelamin</th>
                        <th>Pemilik</th>
                        <th>Ras Hewan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $pets->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['idpet'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['tanggal_lahir'] ?></td>
                        <td><?= $row['warna_tanda'] ?></td>
                        <td><?= $row['jenis_kelamin'] ?></td>
                        <td><?= $row['nama_user'] ?></td>
                        <td><?= $row['nama_ras'] ?></td>
                        <td>
                            <a href="update.php?id=<?= $row['idpet'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $row['idpet'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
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
