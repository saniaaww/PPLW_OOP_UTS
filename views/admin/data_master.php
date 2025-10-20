<!DOCTYPE html>
<html>
<head>
    <title>Data Master</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 80px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 {
            color: #007bff;
            margin-bottom: 30px;
        }
        .menu-link {
            display: block;
            margin: 15px 0;
            padding: 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
            transition: background 0.3s;
        }
        .menu-link:hover {
            background: #0056b3;
        }
        .back {
            margin-top: 30px;
            display: inline-block;
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }
        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Menu Data Master</h2>
        <a href = "user/index.php" class="menu-link">➤ Data User</a>
        <a href = "role_user/index.php" class="menu-link">➤ Manajemen Role</a>
        <a href = "jenis_hewan/index.php" class="menu-link">➤ Jenis Hewan</a>
        <a href = "ras_hewan/index.php" class="menu-link">➤ Ras Hewan</a>
        <a href = "pemilik/index.php" class="menu-link">➤ Data Pemilik</a>
        <a href = "pet/index.php" class="menu-link">➤ Data Pet</a>
        <a href = "kategori/index.php" class="menu-link">➤ Data Kategori</a>
        <a href = "kategori_klinis/index.php" class="menu-link">➤ Data Kategori Klinis</a>
        <a href = "kode_tindakan_terapi/index.php" class="menu-link">➤ Data Kode Tindakan Terapi</a>
        <a href="admin_dashboard.php" class="back">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
