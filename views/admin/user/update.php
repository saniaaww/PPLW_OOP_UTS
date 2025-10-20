<?php
include_once "../../../config/database.php";
include_once "../../../models/class.User_OOP.php";

$db = (new Database())->getConnection();
$user = new User($db);

if (!isset($_GET['id'])) header("Location: index.php");

$user->iduser = $_GET['id'];
$data = $user->readOne()->fetch_assoc();

if ($_POST) {
    $user->nama = $_POST['nama'];
    $user->email = $_POST['email'];
    $user->password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : $data['password'];

    if ($user->update()) {
        header("Location: index.php");
        exit;
    } else {
        $msg = "Gagal mengupdate user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-warning">
      <h4 class="mb-0">✏ Edit User</h4>
    </div>
    <div class="card-body">
      <?php if(isset($msg)): ?><div class="alert alert-danger"><?= $msg; ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= $data['email']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password (kosongkan jika tidak diubah)</label>
          <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
