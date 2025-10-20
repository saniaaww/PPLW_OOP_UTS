<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/ResepsionisController.php';

$db = (new Database())->getConnection();
$controller = new ResepsionisController($db);
$data = $controller->index();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Antrian Temu Dokter</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff3b0, #f8b500);
    }
    .container {
      max-width: 1000px;
      margin: 50px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h2 {
      text-align: center;
      color: #f8b500;
      margin-bottom: 30px;
    }
    .btn-primary {
      background: #f8b500;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s;
      display: inline-block;
      margin-bottom: 20px;
    }
    .btn-primary:hover {
      background: #e09e00;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table th {
      background: #ffcd3c;
      color: #333;
      padding: 12px;
      font-weight: 600;
      border: none;
    }
    table td {
      padding: 10px;
      border-bottom: 1px solid #eee;
      text-align: center;
      font-size: 14px;
      color: #555;
    }
    select {
      padding: 6px;
      border-radius: 8px;
      background: linear-gradient(to right, #fff3b0, #f8b500);
      border: none;
      color: #333;
      font-weight: bold;
    }
    form.status-form {
      margin: 0;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Daftar Antrian Temu Dokter</h2>
    <a href="create.php" class="btn-primary">+ Tambah Antrian</a>
    <table>
      <thead>
        <tr>
          <th>No Urut</th>
          <th>Nama Pet</th>
          <th>No WA Pemilik</th>
          <th>Alamat</th>
          <th>Waktu Daftar</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($data && $data->num_rows > 0): ?>
          <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['no_urut'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['nama_pet'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['no_wa'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['waktu_daftar'] ?? '-') ?></td>
              <td>
                <form method="POST" action="update_status.php" class="status-form">
                  <input type="hidden" name="idreservasi_dokter" value="<?= htmlspecialchars($row['idreservasi_dokter'] ?? '') ?>">
                  <select name="status" onchange="this.form.submit()">
                    <option value="A" <?= $row['status'] == 'A' ? 'selected' : '' ?>>Aktif</option>
                    <option value="S" <?= $row['status'] == 'S' ? 'selected' : '' ?>>Selesai</option>
                  </select>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6">Belum ada antrian</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>