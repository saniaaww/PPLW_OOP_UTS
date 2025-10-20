<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RasHewanController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new RasHewanController($db);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = $controller->show($id);
$jenisList = $controller->getJenisHewan();

if (!$data) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_ras = trim($_POST['nama_ras']);
    $idjenis = intval($_POST['idjenis_hewan']);
    if ($controller->update($id, $nama_ras, $idjenis)) {
        header("Location: index.php");
        exit;
    } else {
        $err = "Gagal update data.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Ras Hewan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg col-md-6 mx-auto">
    <div class="card-header bg-warning text-dark">
      <h4 class="mb-0">✏️ Edit Ras Hewan</h4>
    </div>
    <div class="card-body">
      <?php if (!empty($err)): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Nama Ras</label>
          <input type="text" name="nama_ras" class="form-control" value="<?= htmlspecialchars($data['nama_ras']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis Hewan</label>
          <select name="idjenis_hewan" class="form-select" required>
            <?php while($j = $jenisList->fetch_assoc()): ?>
              <option value="<?= $j['idjenis_hewan'] ?>" <?= $j['idjenis_hewan'] == $data['idjenis_hewan'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($j['nama_jenis_hewan']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
