<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new RoleUserController($db);

$users = $controller->getUsers();
$roles = $controller->getRoles();

$id = $_GET['id'] ?? null;
$data = $controller->show($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller->edit($id, $_POST['iduser'], $_POST['idrole'], $_POST['status']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Role User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4>✏️ Edit Role User</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>User</label>
                    <select name="iduser" class="form-select" required>
                        <?php while($u = $users->fetch_assoc()): ?>
                            <option value="<?= $u['iduser'] ?>" <?= $u['iduser'] == $data['iduser'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="idrole" class="form-select" required>
                        <?php while($r = $roles->fetch_assoc()): ?>
                            <option value="<?= $r['idrole'] ?>" <?= $r['idrole'] == $data['idrole'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['nama_role']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="1" <?= $data['status'] == 1 ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= $data['status'] == 0 ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
