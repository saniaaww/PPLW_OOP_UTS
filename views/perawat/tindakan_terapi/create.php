<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PerawatController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);

$idrekam = $_GET['id'] ?? null;
if (!$idrekam) {
    echo "<script>alert('ID rekam medis tidak ditemukan'); window.location='../../rekam_medis/index.php';</script>";
    exit;
}

// Ambil daftar tindakan dari tabel kode_tindakan_terapi
$tindakanList = $controller->getAllKodeTindakan();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'idrekam_medis' => $idrekam,
        'idkode_tindakan_terapi' => $_POST['idkode_tindakan_terapi']
    ];
    $controller->addDetailTindakan($data);
    echo "<script>alert('✅ Tindakan berhasil ditambahkan'); window.location='../rekam_medis/detail.php?id=$idrekam';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Tindakan Terapi</title>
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

    select {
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
    <h2>➕ Tambah Tindakan Terapi</h2>
    <form method="POST">
      <label>Pilih Tindakan Terapi:</label>
      <select name="idkode_tindakan_terapi" required>
        <option value="">-- Pilih Tindakan --</option>
        <?php while ($t = $tindakanList->fetch_assoc()): ?>
          <option value="<?= $t['idkode_tindakan_terapi'] ?>">
            <?= htmlspecialchars($t['kode']) ?> - <?= htmlspecialchars($t['deskripsi_tindakan_terapi']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <button type="submit" class="btn-primary">Simpan</button>
      <a href="../rekam_medis/detail.php?id=<?= $idrekam ?>" class="btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>