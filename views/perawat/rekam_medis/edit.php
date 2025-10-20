<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PerawatController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('ID tidak ditemukan'); window.location='index.php';</script>";
    exit;
}

$data = $controller->getRekamMedisById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updateData = [
        'anamnesa' => $_POST['anamnesa'],
        'temuan_klinis' => $_POST['temuan_klinis'],
        'diagnosa' => $_POST['diagnosa']
    ];
    $controller->updateRekamMedis($id, $updateData);
    echo "<script>alert('✅ Data berhasil diupdate'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Rekam Medis</title>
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

    textarea {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #b7e4c7;
      background: #f6fff8;
      font-size: 14px;
      margin-bottom: 20px;
      resize: vertical;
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
    <h2>✏️ Edit Rekam Medis</h2>
    <form method="POST">
      <label>Anamnesa:</label>
      <textarea name="anamnesa" rows="3" required><?= htmlspecialchars($data['anamnesa']) ?></textarea>

      <label>Temuan Klinis:</label>
      <textarea name="temuan_klinis" rows="3" required><?= htmlspecialchars($data['temuan_klinis']) ?></textarea>

      <label>Diagnosa:</label>
      <textarea name="diagnosa" rows="3" required><?= htmlspecialchars($data['diagnosa']) ?></textarea>

      <button type="submit" class="btn-primary">Update</button>
      <a href="index.php" class="btn-secondary">Batal</a>
    </form>
  </div>
</body>
</html>