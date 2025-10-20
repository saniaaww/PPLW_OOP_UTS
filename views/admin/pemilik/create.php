<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PemilikController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new PemilikController($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create($_POST['no_wa'], $_POST['alamat'], $_POST['iduser']);
    header("Location: index.php");
    exit;
}

$users = $controller->getUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pemilik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4>➕ Tambah Pemilik</h4>
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label>No WA</label>
          <input type="text" name="no_wa" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Alamat</label>
          <input type="text" name="alamat" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>User</label>
          <select name="iduser" class="form-select" required>
            <option value="">-- Pilih User --</option>
            <?php while($u = $users->fetch_assoc()): ?>
              <option value="<?= $u['iduser'] ?>"><?= htmlspecialchars($u['nama']) ?></option>
            <?php endwhile; ?>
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
