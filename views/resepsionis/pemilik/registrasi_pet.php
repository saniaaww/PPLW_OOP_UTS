<?php
require_once __DIR__ . '/../../../controllers/PetController.php';
require_once __DIR__ . '/../../../config/database.php';

$database = new Database();
$db = $database->getConnection();
$controller = new PetController($db);

if ($_POST) {
    $controller->store(
        $_POST['nama'],
        $_POST['tanggal_lahir'],
        $_POST['warna_tanda'],
        $_POST['jenis_kelamin'],
        $_POST['idpemilik'],
        $_POST['idras_hewan']
    );
    echo "<script>alert('✅ Pet berhasil diregistrasi!'); window.location='registrasi_pet.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi Pet</title>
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
      max-width: 600px;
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
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Registrasi Pet</h2>
    <form method="POST">
      <label>Nama</label>
      <input type="text" name="nama" required>

      <label>Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" required>

      <label>Warna Tanda</label>
      <input type="text" name="warna_tanda">

      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>

      <label>Pemilik</label>
      <select name="idpemilik">
        <?php
        $pemilik = $db->query("SELECT * FROM pemilik");
        while ($row = $pemilik->fetch_assoc()) {
            echo "<option value='{$row['idpemilik']}'>{$row['no_wa']} - {$row['alamat']}</option>";
        }
        ?>
      </select>

      <label>Ras Hewan</label>
      <select name="idras_hewan">
        <?php
        $ras = $db->query("SELECT * FROM ras_hewan");
        while ($row = $ras->fetch_assoc()) {
            echo "<option value='{$row['idras_hewan']}'>{$row['nama_ras']}</option>";
        }
        ?>
      </select>

      <button type="submit" class="btn">Daftar</button>
    </form>
  </div>
</body>
</html>