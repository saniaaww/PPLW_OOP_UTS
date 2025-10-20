<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KodeTindakanTerapiController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KodeTindakanTerapiController($db);

$kategori = $db->query("SELECT * FROM kategori");
$kategori_klinis = $db->query("SELECT * FROM kategori_klinis");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($controller->store($_POST['kode'], $_POST['deskripsi'], $_POST['idkategori'], $_POST['idkategori_klinis'])) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menambah tindakan terapi.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kode Tindakan Terapi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ Tambah Kode Tindakan Terapi</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="kode" class="form-label">Kode</label>
                    <input type="text" name="kode" id="kode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Tindakan</label>
                    <input type="text" name="deskripsi" id="deskripsi" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="idkategori" class="form-label">Kategori</label>
                    <select name="idkategori" id="idkategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($row = $kategori->fetch_assoc()) { ?>
                            <option value="<?= $row['idkategori'] ?>"><?= $row['nama_kategori'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="idkategori_klinis" class="form-label">Kategori Klinis</label>
                    <select name="idkategori_klinis" id="idkategori_klinis" class="form-select" required>
                        <option value="">-- Pilih Kategori Klinis --</option>
                        <?php while ($row = $kategori_klinis->fetch_assoc()) { ?>
                            <option value="<?= $row['idkategori_klinis'] ?>"><?= $row['nama_kategori_klinis'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
