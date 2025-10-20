<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new RoleUserController($db);

// Ambil semua user
$users = $db->query("SELECT * FROM user");

// Ambil semua role
$roles = $db->query("SELECT * FROM role");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $iduser = $_POST['iduser'];
    $idrole = $_POST['idrole'];
    $status = $_POST['status'];

    if ($controller->store($iduser, $idrole, $status)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menambahkan role user.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Role User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">➕ Tambah Role User</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <!-- Dropdown User -->
                <div class="mb-3">
                    <label for="iduser" class="form-label">User</label>
                    <select name="iduser" id="iduser" class="form-select" required>
                        <option value="">-- Pilih User --</option>
                        <?php while($u = $users->fetch_assoc()): ?>
                            <option value="<?= $u['iduser'] ?>"><?= htmlspecialchars($u['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Dropdown Role -->
                <div class="mb-3">
                    <label for="idrole" class="form-label">Role</label>
                    <select name="idrole" id="idrole" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <?php while($r = $roles->fetch_assoc()): ?>
                            <option value="<?= $r['idrole'] ?>"><?= htmlspecialchars($r['nama_role']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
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
