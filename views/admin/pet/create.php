<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/petController.php';

// koneksi DB
$database = new Database();
$db = $database->getConnection();
$controller = new PetController($db);

// ambil semua pemilik (join ke user)
$pemilikList = $db->query("
    SELECT pem.idpemilik, u.nama 
    FROM pemilik pem
    JOIN user u ON pem.iduser = u.iduser
")->fetch_all(MYSQLI_ASSOC);

// ambil semua ras hewan
$rasList = $db->query("
    SELECT idras_hewan, nama_ras 
    FROM ras_hewan
")->fetch_all(MYSQLI_ASSOC);

// proses simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = $_POST['nama'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $warna_tanda   = $_POST['warna_tanda'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $idpemilik     = $_POST['idpemilik'] ?? '';
    $idras_hewan   = $_POST['idras_hewan'] ?? '';

    if ($controller->store($nama, $tanggal_lahir, $warna_tanda, $jenis_kelamin, $idpemilik, $idras_hewan)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>❌ Gagal menambah data.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Tambah Data Pet</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Pet</label>
                    <input type="text" name="nama" value="<?= $_POST['nama'] ?? '' ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= $_POST['tanggal_lahir'] ?? '' ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna Tanda</label>
                    <input type="text" name="warna_tanda" value="<?= $_POST['warna_tanda'] ?? '' ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">--Pilih--</option>
                        <option value="L" <?= (($_POST['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= (($_POST['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pemilik</label>
                    <select name="idpemilik" class="form-select" required>
                        <option value="">--Pilih Pemilik--</option>
                        <?php foreach ($pemilikList as $pemilik): ?>
                            <option value="<?= $pemilik['idpemilik'] ?>" 
                                <?= (($_POST['idpemilik'] ?? '') == $pemilik['idpemilik']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pemilik['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ras Hewan</label>
                    <select name="idras_hewan" class="form-select" required>
                        <option value="">--Pilih Ras Hewan--</option>
                        <?php foreach ($rasList as $ras): ?>
                            <option value="<?= $ras['idras_hewan'] ?>" 
                                <?= (($_POST['idras_hewan'] ?? '') == $ras['idras_hewan']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ras['nama_ras']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">💾 Simpan</button>
                <a href="index.php" class="btn btn-secondary">⬅️ Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
