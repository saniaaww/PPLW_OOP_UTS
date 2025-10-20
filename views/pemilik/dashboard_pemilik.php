<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: ../../auth/login_OOP.php");
    exit;
}

$nama = isset($_SESSION['user']['nama']) ? htmlspecialchars($_SESSION['user']['nama']) : 'Pengguna';
$role = isset($_SESSION['user']['nama_role']) ? htmlspecialchars($_SESSION['user']['nama_role']) : 'Role tidak diketahui';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pemilik</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffe0f0, #fbd3e9, #fce4ec);
      margin: 0;
      padding: 0;
      color: #6d2c3d;
    }

    .navbar {
      background: #ffc2d1;
      padding: 10px 20px;
      border-bottom: 2px solid #ffb3c6;
      box-shadow: 0 4px 10px rgba(255, 192, 203, 0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar img {
      height: 60px;
    }

    .navbar .nav-links a {
      margin-left: 20px;
      text-decoration: none;
      color: #6d2c3d;
      font-weight: 600;
      transition: 0.3s ease;
    }

    .navbar .nav-links a:hover {
      color: #4a1c2f;
    }

    .container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff0f6;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      text-align: center;
    }

    h2 {
      font-size: 2rem;
      color: #d6336c;
      margin-bottom: 10px;
    }

    p {
      font-size: 1.1rem;
      margin-bottom: 20px;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-top: 20px;
    }

    .menu a {
      display: block;
      padding: 12px 20px;
      background: #ffc2d1;
      color: #6d2c3d;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      transition: 0.3s ease;
      box-shadow: 0 4px 10px rgba(255, 192, 203, 0.3);
    }

    .menu a:hover {
      background: #ffb3c6;
      color: #4a1c2f;
    }
  </style>
</head>
<body>

  <div class="navbar">
    <img src="../../gambar/Logo UNAIR BIRU.png" alt="Logo UNAIR">
    <div class="nav-links">
      <a href="../../auth/logout.php">🚪 Logout</a>
    </div>
  </div>

  <div class="container">
    <h2>🎀 Dashboard Pemilik</h2>
    <p>Halo, <strong><?= $nama ?> 👋</strong></p>
    <p>Selamat datang di halaman <strong><?= $role ?></strong></p>
    <div class="menu">
      <a href="pet.php">🐶 Daftar Hewan Peliharaan</a>
      <a href="reservasi.php">📅 Daftar Reservasi</a>
      <a href="rekam_medis.php">🩺 Rekam Medis & Tindakan</a>
    </div>
  </div>

</body>
</html>