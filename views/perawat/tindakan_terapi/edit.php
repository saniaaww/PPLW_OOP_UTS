<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KodeTindakanTerapiController.php';

$db = (new Database())->getConnection();
$controller = new KodeTindakanTerapiController($db);

$id = $_GET['id'] ?? null;
$idrekam = $_GET['idrekam'] ?? null;

if (!$id || !is_numeric($id) || !$idrekam || !is_numeric($idrekam)) {
    echo "<script>alert('ID tidak valid'); window.location='../rekam_medis/detail.php';</script>";
    exit;
}

$data = $controller->getById($id);
if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='../rekam_medis/detail.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = [
        'kode' => $_POST['kode'],
        'deskripsi_tindakan_terapi' => $_POST['deskripsi_tindakan_terapi'],
        'idkategori' => $_POST['idkategori'],
        'idkategori_klinis' => $_POST['idkategori_klinis']
    ];
    $controller->update($id, $update);
    echo "<script>alert('✅ Tindakan berhasil diupdate'); window.location='../rekam_medis/detail.php?id=$idrekam';</script>";
    exit;
}
?>
<!-- HTML dan CSS tetap sama seperti versi hijau sage sebelumnya -->
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Tindakan Terapi</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #d8f3dc, #b7e4c7, #95d5b2);
      color: #1b4332;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 700px;
      margin: 60px auto;
      background: #ffffff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #b7e4c7;
      background: #f6fff8;
      font-size: 14px;
      margin-bottom: 20px;
      color: #1b4332;
    }

    .btn-primary, .btn-secondary {
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      margin-right: 10px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #74c69d, #52b788);
      color: white;
      border: none;
      cursor: pointer;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #52b788, #40916c);
    }

    .btn-secondary {
      background: #d8f3dc;
      color: #1b4332;
    }

    .btn-secondary:hover {
      background: #b7e4c7;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>✏️ Edit Tindakan Terapi</h2>
    <form method="POST">
      <label>Kode Tindakan:</label>
      <input type="text" name="kode" value="<?= htmlspecialchars($data['kode']) ?>" required>

      <label>Deskripsi Tindakan:</label>
      <textarea name="deskripsi_tindakan_terapi" rows="4" required><?= htmlspecialchars($data['deskripsi_tindakan_terapi']) ?></textarea>

      <label>Kategori:</label>
      <select name="idkategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="1" <?= $data['idkategori'] == 1 ? 'selected' : '' ?>>Medis</option>
        <option value="2" <?= $data['idkategori'] == 2 ? 'selected' : '' ?>>Bedah</option>
        <option value="3" <?= $data['idkategori'] == 3 ? 'selected' : '' ?>>Rehabilitasi</option>
      </select>

      <label>Kategori Klinis:</label>
      <select name="idkategori_klinis" required>
        <option value="">-- Pilih Kategori Klinis --</option>
        <option value="1" <?= $data['idkategori_klinis'] == 1 ? 'selected' : '' ?>>Ringan</option>
        <option value="2" <?= $data['idkategori_klinis'] == 2 ? 'selected' : '' ?>>Sedang</option>
        <option value="3" <?= $data['idkategori_klinis'] == 3 ? 'selected' : '' ?>>Berat</option>
      </select>

      <button type="submit" class="btn-primary">Update</button>
      <a href="index.php" class="btn-secondary">Batal</a>
    </form>
  </div>
</body>
</html>