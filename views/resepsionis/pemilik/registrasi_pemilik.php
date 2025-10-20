<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/ResepsionisController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new ResepsionisController($db);

$users = $controller->getUsers();

$err = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $iduser = intval($_POST['iduser'] ?? 0);
    $no_wa = trim($_POST['no_wa'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($iduser <= 0 || $no_wa === '' || $alamat === '') {
        $err = "Semua field harus diisi.";
    } else {

        require_once __DIR__ . '/../../../models/class.Pemilik_OOP.php';
        $pemilikModel = new Pemilik($db);
        $ok = $pemilikModel->createPemilik($no_wa, $alamat, $iduser);

        if ($ok) {
            $success = true;
            $idpemilik = $db->insert_id;

            require_once __DIR__ . '/../../../models/class.Pet_OOP.php';
            $petModel = new Pet($db);
            $petCreated = $petModel->create(
                "Pet Baru",
                date('Y-m-d'),
                "Coklat Putih",
                "L",
                $idpemilik,
                1
            );

            if ($petCreated) {
                $idpet = $db->insert_id;
              
                echo "<script>
                    alert('✅ Pemilik & Pet berhasil disimpan!');
                    window.location='../resepsionis_dashboard.php';
                </script>";
                exit;
            } else {
                $err = "Gagal membuat pet default.";
            }
        } else {
            $err = "Gagal menyimpan ke database (pemilik).";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Registrasi Pemilik — Resepsionis</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff3b0, #f8b500);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .container {
      width: 100%;
      max-width: 600px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h2 {
      text-align: center;
      color: #f8b500;
      margin-bottom: 25px;
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
      color: #333;
    }
    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
      margin-bottom: 20px;
      background: #fff8dc;
    }
    .btn {
      background: #f8b500;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.3s;
    }
    .btn:hover {
      background: #e09e00;
    }
    .btn-secondary {
      background: #ddd;
      color: #333;
      margin-left: 10px;
    }
    .btn-secondary:hover {
      background: #bbb;
    }
    .alert {
      background: #f8d7da;
      color: #721c24;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Registrasi Pemilik</h2>

    <?php if ($err): ?>
      <div class="alert"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div>
        <label>User (akun) — pilih dari daftar</label>
        <select name="iduser" required>
          <option value="">-- Pilih User --</option>
          <?php if ($users && $users->num_rows): ?>
            <?php while($u = $users->fetch_assoc()): ?>
              <option value="<?= $u['iduser'] ?>" <?= (isset($_POST['iduser']) && $_POST['iduser']==$u['iduser']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($u['nama']) ?> (id: <?= $u['iduser'] ?>)
              </option>
            <?php endwhile; ?>
          <?php else: ?>
            <option value="">Belum ada user. Buat user dulu.</option>
          <?php endif; ?>
        </select>
      </div>

      <div>
        <label>No WA</label>
        <input type="text" name="no_wa" value="<?= htmlspecialchars($_POST['no_wa'] ?? '') ?>" required>
      </div>

      <div>
        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>" required>
      </div>

      <div style="margin-top:12px;">
        <button type="submit" class="btn">Simpan</button>
        <a href="../resepsionis_dashboard.php" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</body>
</html>