<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: ../../auth/login_OOP.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perawat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #d8f3dc, #b7e4c7, #95d5b2);
            min-height: 100vh;
            color: #2d3436;
        }

        /* Navbar */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .navbar {
            background: #95d5b2;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .navbar img {
            height: 80px;
        }

        .navbar a {
            text-decoration: none;
            color: #1b4332;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 20px;
            background: #d8f3dc;
            transition: all 0.3s ease;
        }

        .navbar a:hover {
            background: #52b788;
            color: white;
        }

        /* Header */
        .header {
            text-align: center;
            margin-top: 30px;
        }

        .header h2 {
            font-size: 2rem;
            color: #1b4332;
        }

        .header p {
            color: #2d6a4f;
            margin-top: -5px;
        }

        /* Card Menu */
        .card {
            margin: 50px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            width: 400px;
            text-align: center;
        }

        .card ul {
            list-style: none;
            padding: 0;
        }

        .card ul li {
            margin-bottom: 15px;
        }

        .card ul li a {
            text-decoration: none;
            color: #1b4332;
            font-weight: bold;
            display: block;
            padding: 12px;
            border-radius: 10px;
            background: linear-gradient(135deg, #b7e4c7, #95d5b2);
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .card ul li a:hover {
            background: linear-gradient(135deg, #74c69d, #52b788);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 10px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<table class="navbar" cellpadding="20">
    <tr>
        <td align="left">
            <img src="../../gambar/Logo UNAIR BIRU.png" alt="Logo UNAIR">
        </td>
        <td align="right">
            <a href="../../auth/logout.php">Logout</a>
        </td>
    </tr>
</table>

<!-- Header -->
<div class="header">
    <?php
    if (isset($_SESSION['user']['nama_role'])) {
        $nama = isset($_SESSION['user']['nama']) ? htmlspecialchars($_SESSION['user']['nama']) : 'Pengguna';
        $role = isset($_SESSION['user']['nama_role']) ? htmlspecialchars($_SESSION['user']['nama_role']) : 'Role tidak diketahui';
        echo "<h2>Halo, $nama 👋</h2>";
        echo "<p>Selamat datang di halaman $role</p>";
    }
    ?>
</div>

<!-- Card Menu -->
<div class="card">
    <ul>
        <li><a href="rekam_medis/index.php">📋 Rekam Medis</a></li>
    </ul>
</div>

</body>
</html>
