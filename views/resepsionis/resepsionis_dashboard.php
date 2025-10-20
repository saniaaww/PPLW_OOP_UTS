<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: ../../../auth/login_OOP.php");
    exit;
}
$nama = isset($_SESSION['user']['nama']) ? htmlspecialchars($_SESSION['user']['nama']) : 'Pengguna';
$role = isset($_SESSION['user']['nama_role']) ? htmlspecialchars($_SESSION['user']['nama_role']) : 'Role tidak diketahui';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Resepsionis</title>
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
    .navbar {
      width: 100%;
      background: #f8b500;
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .navbar img {
      height: 80px;
    }
    .navbar a {
      color: black;
      text-decoration: none;
      font-weight: 600;
    }
    .greeting {
      text-align: center;
      margin-top: 30px;
      color: #333;
    }
    .greeting h2 {
      margin: 0;
      font-size: 24px;
    }
    .greeting p {
      margin-top: 5px;
      font-size: 16px;
    }
    .section-wrapper {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      margin: 40px auto;
      max-width: 1100px;
    }
    .container {
      width: 45%;
      min-width: 300px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }
    .container-header {
      background: #f8b500;
      text-align: center;
      padding: 15px;
      font-weight: bold;
      font-size: 20px;
      color: #333;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
    .tabs {
      display: flex;
      background: #f8b500;
    }
    .tab {
      flex: 1;
      text-align: center;
      padding: 15px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      transition: background 0.3s;
    }
    .tab.active {
      background: #fff3b0;
      color: #333;
    }
    .content-wrapper {
      display: flex;
      width: 200%;
      transition: transform 0.4s ease;
    }
    .content {
      width: 50%;
      padding: 30px 20px;
      text-align: center;
    }
    .content img {
      width: 100px;
      margin-bottom: 15px;
    }
    .content p {
      font-size: 14px;
      color: #555;
      margin-bottom: 20px;
    }
    .content a {
      display: inline-block;
      padding: 10px 20px;
      background: #f8b500;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: background 0.3s;
    }
    .content a:hover {
      background: #e09e00;
    }
    .dokter-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 30px 20px;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <img src="../../gambar/Logo UNAIR BIRU.png" alt="Logo UNAIR">
    <a href="../../auth/logout.php">Logout</a>
  </div>

  <!-- Greeting -->
  <div class="greeting">
    <h2>Halo, <?= $nama ?> 👋</h2>
    <p>Selamat datang di halaman <?= $role ?></p>
  </div>

  <!-- Section: Register & Temu Dokter -->
  <div class="section-wrapper">

    <!-- Container Register -->
    <div class="container">
      <div class="container-header">📝 Register</div>
      <div class="tabs">
        <div class="tab active" onclick="switchTab(0)">🧍‍♀️ Pemilik</div>
        <div class="tab" onclick="switchTab(1)">🐶 Pet</div>
      </div>
      <div class="content-wrapper" id="slider">
        <div class="content">
          <img src="https://img.icons8.com/fluency/96/user-group-man-man.png" alt="Pemilik">
          <p>Daftar sebagai pemilik dan kelola profil hewanmu dengan mudah!</p>
          <a href="pemilik/registrasi_pemilik.php">Mulai Registrasi Pemilik</a>
        </div>
        <div class="content">
          <img src="https://img.icons8.com/fluency/96/dog.png" alt="Pet">
          <p>Daftarkan hewan kesayanganmu dan buat profilnya makin keren!</p>
          <a href="pemilik/registrasi_pet.php">Mulai Registrasi Pet</a>
        </div>
      </div>
    </div>

    <!-- Container Temu Dokter -->
    <div class="container">
      <div class="container-header">🩺 Temu Dokter</div>
       <div class="content-wrapper" id="slider"></div>
      <div class="content">
        <img src="https://img.icons8.com/fluency/96/stethoscope.png" alt="Dokter">
        <p>Konsultasi langsung dengan dokter hewan terpercaya dan profesional.</p>
        <a href="temu_dokter/index.php">Mulai Temu Dokter</a>
      </div>
    </div>

  </div>

  <script>
    let currentTab = 0;
    const slider = document.getElementById('slider');
    const tabs = document.querySelectorAll('.tab');

    function switchTab(index) {
      currentTab = index;
      slider.style.transform = `translateX(-${index * 50}%)`;
      tabs.forEach(tab => tab.classList.remove('active'));
      tabs[index].classList.add('active');
    }

    // Swipe gesture
    let startX = 0;
    slider.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    });

    slider.addEventListener('touchend', e => {
      let endX = e.changedTouches[0].clientX;
      let diff = startX - endX;
      if (Math.abs(diff) > 50) {
        if (diff > 0 && currentTab < 1) switchTab(currentTab + 1);
        else if (diff < 0 && currentTab > 0) switchTab(currentTab - 1);
      }
    });
  </script>

</body>
</html>