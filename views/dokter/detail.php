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
      background: linear-gradient(135deg, #dbeafe, #bfdbfe, #93c5fd);
      color: #1e3a8a;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 900px;
      margin: 60px auto;
      background: #ffffff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #1e40af;
    }
    .section {
      margin-bottom: 30px;
    }
    .section h3 {
      margin-bottom: 10px;
      font-size: 1.2rem;
      color: #2563eb;
    }
    .info {
      background: #eff6ff;
      padding: 15px;
      border-radius: 10px;
      border: 1px solid #bfdbfe;
    }
    .info p {
      margin: 6px 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid #bfdbfe;
    }
    thead {
      background: #bfdbfe;
    }
    .btn-secondary {
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      text-decoration: none;
      background: #dbeafe;
      color: #1e3a8a;
      display: inline-block;
      margin-top: 20px;
    }
    .btn-secondary:hover {
      background: #93c5fd;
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
        <p><strong>No. Urut:</strong> <?= htmlspecialchars($rekam['no_urut'] ?? '-') ?></p>
        <p><strong>Waktu Daftar:</strong> <?= htmlspecialchars($rekam['waktu_daftar'] ?? '-') ?></p>
        <p><strong>Dokter Pemeriksa:</strong> <?= htmlspecialchars($rekam['nama_dokter'] ?? '-') ?></p>
        <p><strong>Anamnesa:</strong> <?= htmlspecialchars($rekam['anamnesa'] ?? '-') ?></p>
        <p><strong>Temuan Klinis:</strong> <?= htmlspecialchars($rekam['temuan_klinis'] ?? '-') ?></p>
        <p><strong>Diagnosa:</strong> <?= htmlspecialchars($rekam['diagnosa'] ?? '-') ?></p>
      </div>
    </div>

    <div class="section">
      <h3>💊 Tindakan Terapi</h3>
      <?php if ($detailList && $detailList->num_rows > 0): ?>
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
                <td><?= htmlspecialchars($t['kode'] ?? '-') ?></td>
                <td><?= htmlspecialchars($t['deskripsi_tindakan_terapi'] ?? '-') ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>Tidak ada tindakan terapi yang tercatat.</p>
      <?php endif; ?>
    </div>

    <a href="dokter_dashboard.php" class="btn-secondary">⬅ Kembali</a>
  </div>
</body>
</html>