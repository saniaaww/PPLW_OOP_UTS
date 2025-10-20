<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KategoriKlinisController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KategoriKlinisController($db);

// auto increment manual
$result = $db->query("SELECT MAX(idkategori_klinis) AS max_id FROM kategori_klinis");
$row = $result->fetch_assoc();
$next_id = $row['max_id'] + 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['idkategori_klinis'];
    $nama = $_POST['nama_kategori_klinis'];
    if ($controller->store($id, $nama)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menambah kategori klinis.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori Klinis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ Tambah Kategori Klinis</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="idkategori_klinis" class="form-label">ID</label>
                    <input type="text" name="idkategori_klinis" id="idkategori_klinis" value="<?= $next_id ?>" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Kategori Klinis</label>
                    <input type="text" name="nama_kategori_klinis" id="nama" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
