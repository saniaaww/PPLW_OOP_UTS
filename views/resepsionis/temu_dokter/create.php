<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/ResepsionisController.php';

$db = (new Database())->getConnection();
$controller = new ResepsionisController($db);
$pets = $controller->getPet();

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idpet = $_POST['idpet'] ?? '';
    if (!$idpet) {
        $error = 'Silakan pilih hewan terlebih dahulu.';
    } else {
        if ($controller->daftarTemuDokter($idpet)) {
            $success = true;
        } else {
            $error = 'Gagal menambahkan antrian.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Antrian Temu Dokter</title>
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
    .form-container {
      background: white;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 500px;
    }
    h2 {
      text-align: center;
      color: #f8b500;
      margin-bottom: 25px;
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
      color: #333;
    }
    select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
      margin-bottom: 20px;
      background: #fff8dc;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: #f8b500;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s;
      cursor: pointer;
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
    .message {
      text-align: center;
      margin-bottom: 15px;
      font-weight: 600;
    }
    .message.success {
      color: green;
    }
    .message.error {
      color: red;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Tambah Antrian Temu Dokter</h2>

    <?php if ($success): ?>
      <div class="message success">✅ Antrian berhasil ditambahkan!</div>
    <?php elseif ($error): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="idpet">Pilih Hewan:</label>
      <select name="idpet" id="idpet" required>
        <option value="">-- Pilih Hewan --</option>
        <?php while ($p = $pets->fetch_assoc()): ?>
          <option value="<?= $p['idpet'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
        <?php endwhile; ?>
      </select>

      <button type="submit" class="btn">Tambah</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>