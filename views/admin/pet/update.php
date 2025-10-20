<?php
// views/pet/update.php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PetController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new PetController($db);

// validasi id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    die("ID tidak ditemukan.");
}

// ambil data pet (edit)
$pet = $controller->edit($id);
if (!$pet) {
    die("Data pet tidak ditemukan.");
}

// ambil opsi dropdown
$pemilikList = $controller->getPemilikList();
$rasList = $controller->getRasList();

// proses form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $warna_tanda = $_POST['warna_tanda'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $idpemilik = (int)($_POST['idpemilik'] ?? 0);
    $idras_hewan = (int)($_POST['idras_hewan'] ?? 0);

    if ($controller->update($id, $nama, $tanggal_lahir, $warna_tanda, $jenis_kelamin, $idpemilik, $idras_hewan)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan perubahan.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-warning">✏️ Edit Pet</div>
        <div class="card-body">
            <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Pet</label>
                    <input class="form-control" name="nama" value="<?= htmlspecialchars($pet['nama_pet'] ?? $pet['nama'] ?? '') ?>" required>
                    <!-- note: some versions use nama_pet alias; fallback to nama -->
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tanggal_lahir" value="<?= htmlspecialchars($pet['tanggal_lahir'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna Tanda</label>
                    <input class="form-control" name="warna_tanda" value="<?= htmlspecialchars($pet['warna_tanda'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" <?= (($pet['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= (($pet['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pemilik</label>
                    <select name="idpemilik" class="form-select" required>
                        <?php while ($row = $pemilikList->fetch_assoc()): ?>
                            <option value="<?= $row['idpemilik'] ?>" <?= ($row['idpemilik'] == ($pet['idpemilik'] ?? '')) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($row['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ras Hewan</label>
                    <select name="idras_hewan" class="form-select" required>
                        <?php while ($r = $rasList->fetch_assoc()): ?>
                            <option value="<?= $r['idras_hewan'] ?>" <?= ($r['idras_hewan'] == ($pet['idras_hewan'] ?? '')) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['nama_ras']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button class="btn btn-warning">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
