<?php
require_once __DIR__ . '../../../config/Database.php';
require_once __DIR__ . '../../../controllers/PerawatController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('ID tidak ditemukan'); window.location='index.php';</script>";
    exit;
}

$rekam = $controller->getRekamMedisById($id);
$detailList = $controller->getDetailByRekam($id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Rekam Medis</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffe0f0, #fbd3e9, #fce4ec);
      color: #6d2c3d;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 60px auto;
      background: #fff0f6;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      color: #d6336c;
      margin-bottom: 25px;
    }

    .section {
      margin-bottom: 30px;
    }

    .section h3 {
      margin-bottom: 10px;
      font-size: 1.2rem;
      color: #d6336c;
    }

    .info {
      background: #ffe5ec;
      padding: 15px;
      border-radius: 12px;
      border: 1px solid #ffc2d1;
    }

    .info p {
      margin: 6px 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 14px;
      text-align: left;
    }

    thead {
      background: #ffc2d1;
      color: #6d2c3d;
    }

    tbody tr:nth-child(even) {
      background: #ffe5ec;
    }

    tbody tr:hover {
      background: #ffd6e0;
      transition: 0.2s ease;
    }

    .btn-secondary, .btn-primary {
      padding: 10px 20px;
      border-radius: 12px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      margin-top: 20px;
      box-shadow: 0 4px 10px rgba(255, 192, 203, 0.3);
    }

    .btn-secondary {
      background: #ffc2d1;
      color: #6d2c3d;
    }

    .btn-secondary:hover {
      background: #ffb3c6;
      color: #4a1c2f;
    }

    .btn-primary {
      background: linear-gradient(135deg, #ffb3c6, #ff99bb);
      color: white;
      border: none;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #ff99bb, #ff80aa);
    }

    .actions a {
      margin-right: 8px;
      text-decoration: none;
      font-weight: bold;
      color: #d6336c;
    }

    .actions a:hover {
      color: #4a1c2f;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🔍 Detail Rekam Medis</h2>

    <div class="section">
      <h3>📋 Informasi Rekam Medis</h3>
      <div class="info">
        <p><strong>Pet:</strong> <?= htmlspecialchars($rekam['nama_pet'] ?? '-') ?></p>
        <p><strong>Pemilik:</strong> <?= htmlspecialchars($rekam['nama_pemilik'] ?? '-') ?></p>
        <p><strong>No. Urut:</strong> <?= $rekam['no_urut'] ?></p>
        <p><strong>Waktu Daftar:</strong> <?= !empty($rekam['waktu_daftar']) ? date('d M Y H:i', strtotime($rekam['waktu_daftar'])) : '—' ?></p>
        <p><strong>Dokter Pemeriksa:</strong> <?= htmlspecialchars($rekam['nama_dokter'] ?? '-') ?></p>
        <p><strong>Anamnesa:</strong> <?= htmlspecialchars($rekam['anamnesa']) ?></p>
        <p><strong>Temuan Klinis:</strong> <?= htmlspecialchars($rekam['temuan_klinis']) ?></p>
        <p><strong>Diagnosa:</strong> <?= htmlspecialchars($rekam['diagnosa']) ?></p>
      </div>
    </div>

    <div class="section">
      <h3>💊 Tindakan Terapi</h3>
      <?php if ($detailList->num_rows > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Nama Tindakan</th>
              <th>Deskripsi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($t = $detailList->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($t['kode']) ?></td>
                <td><?= htmlspecialchars($t['deskripsi_tindakan_terapi']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>Tidak ada tindakan terapi yang tercatat.</p>
      <?php endif; ?>
    </div>

    <a href="dashboard_pemilik.php" class="btn-secondary">⬅ Kembali</a>
  </div>
</body>
</html>