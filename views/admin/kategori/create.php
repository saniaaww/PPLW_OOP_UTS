<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KategoriController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KategoriController($db);

// cari ID berikutnya
$result = $db->query("SELECT MAX(idkategori) AS max_id FROM kategori");
$row = $result->fetch_assoc();
$next_id = $row['max_id'] + 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['idkategori'];
    $nama = $_POST['nama_kategori'];
    if ($controller->store($id, $nama)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menambah kategori.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ Tambah Kategori</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="idkategori" class="form-label">ID Kategori</label>
                    <input type="text" name="idkategori" id="idkategori" value="<?= $next_id ?>" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
