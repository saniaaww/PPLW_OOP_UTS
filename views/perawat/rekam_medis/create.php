<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PerawatController.php';
require_once __DIR__ . '/../../../controllers/UserController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);
$userController = new userController($db);

// Ambil antrian yang belum punya rekam medis
$antrianList = $controller->getReservasiTanpaRekamMedis();

// Ambil user yang punya role "Dokter"
$dokterList = $userController->getAllDokter(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'idreservasi_dokter' => $_POST['idreservasi_dokter'],
        'anamnesa' => $_POST['anamnesa'],
        'temuan_klinis' => $_POST['temuan_klinis'],
        'diagnosa' => $_POST['diagnosa'],
        'dokter_pemeriksa' => $_POST['dokter_pemeriksa']
    ];
    $controller->createRekamMedis($data);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Rekam Medis</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #d8f3dc, #b7e4c7, #95d5b2);
      color: #1b4332;
      min-height: 100vh;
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
      color: #1b4332;
      font-size: 1.8rem;
      margin-bottom: 25px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #1b4332;
    }

    input[type="text"],
    select,
    textarea {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: 1px solid #b7e4c7;
      background: #f6fff8;
      font-size: 14px;
      margin-bottom: 20px;
      color: #1b4332;
    }

    textarea {
      resize: vertical;
    }

    .btn-primary {
      background: linear-gradient(135deg, #74c69d, #52b788);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
      margin-right: 10px;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #52b788, #40916c);
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: #d8f3dc;
      color: #1b4332;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s ease;
    }

    .btn-secondary:hover {
      background: #b7e4c7;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>➕ Tambah Rekam Medis</h2>
    <form method="POST">
      <label>Pilih Antrian Temu Dokter:</label>
      <select name="idreservasi_dokter" required>
        <option value="">-- Pilih Antrian --</option>
        <?php while ($row = $antrianList->fetch_assoc()): ?>
          <option value="<?= $row['idreservasi_dokter'] ?>">
            <?= 'No. ' . $row['no_urut'] . ' - ' . $row['nama_pet'] . ' (' . $row['waktu_daftar'] . ')' ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label>Dokter Pemeriksa:</label>
      <select name="dokter_pemeriksa" required>
        <option value="">-- Pilih Dokter --</option>
        <?php while ($d = $dokterList->fetch_assoc()): ?>
          <option value="<?= $d['iduser'] ?>">
            <?= htmlspecialchars($d['nama']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label>Anamnesa:</label>
      <textarea name="anamnesa" rows="3" required></textarea>

      <label>Temuan Klinis:</label>
      <textarea name="temuan_klinis" rows="3" required></textarea>

      <label>Diagnosa:</label>
      <textarea name="diagnosa" rows="3" required></textarea>

      <button type="submit" class="btn-primary">Simpan</button>
      <a href="index.php" class="btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>