<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KategoriController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KategoriController($db);
$data = $controller->edit($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($_GET['id'], $_POST['nama_kategori']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0">✏️ Edit Kategori</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="idkategori" class="form-label">ID Kategori</label>
                    <input type="text" value="<?= $data['idkategori'] ?>" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama" class="form-control" value="<?= $data['nama_kategori'] ?>" required>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
