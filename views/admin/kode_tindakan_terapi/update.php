<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KodeTindakanTerapiController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KodeTindakanTerapiController($db);

$data = $controller->edit($_GET['id']);
$kategori = $db->query("SELECT * FROM kategori");
$kategori_klinis = $db->query("SELECT * FROM kategori_klinis");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($_GET['id'], $_POST['kode'], $_POST['deskripsi'], $_POST['idkategori'], $_POST['idkategori_klinis']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kode Tindakan Terapi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0">✏️ Edit Kode Tindakan Terapi</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="kode" class="form-label">Kode</label>
                    <input type="text" name="kode" id="kode" class="form-control" value="<?= $data['kode'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Tindakan</label>
                    <input type="text" name="deskripsi" id="deskripsi" class="form-control" value="<?= $data['deskripsi_tindakan_terapi'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="idkategori" class="form-label">Kategori</label>
                    <select name="idkategori" id="idkategori" class="form-select" required>
                        <?php while ($row = $kategori->fetch_assoc()) { ?>
                            <option value="<?= $row['idkategori'] ?>" <?= $row['idkategori'] == $data['idkategori'] ? 'selected' : '' ?>>
                                <?= $row['nama_kategori'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="idkategori_klinis" class="form-label">Kategori Klinis</label>
                    <select name="idkategori_klinis" id="idkategori_klinis" class="form-select" required>
                        <?php while ($row = $kategori_klinis->fetch_assoc()) { ?>
                            <option value="<?= $row['idkategori_klinis'] ?>" <?= $row['idkategori_klinis'] == $data['idkategori_klinis'] ? 'selected' : '' ?>>
                                <?= $row['nama_kategori_klinis'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
