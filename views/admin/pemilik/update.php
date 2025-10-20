<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PemilikController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new PemilikController($db);

$id = $_GET['id'];
$data = $controller->edit($id);
$users = $controller->getUsers();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id, $_POST['no_wa'], $_POST['alamat'], $_POST['iduser']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pemilik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-header bg-warning text-dark">
      <h4>✏️ Edit Pemilik</h4>
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label>No WA</label>
          <input type="text" name="no_wa" class="form-control" value="<?= $data['no_wa'] ?>" required>
        </div>
        <div class="mb-3">
          <label>Alamat</label>
          <input type="text" name="alamat" class="form-control" value="<?= $data['alamat'] ?>" required>
        </div>
        <div class="mb-3">
          <label>User</label>
          <select name="iduser" class="form-select" required>
            <?php while($u = $users->fetch_assoc()): ?>
              <option value="<?= $u['iduser'] ?>" <?= $u['iduser']==$data['iduser'] ? 'selected':'' ?>>
                <?= htmlspecialchars($u['nama']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
