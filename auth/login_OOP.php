<?php
session_start();
require_once '../config/Database.php';
require_once '../models/class.User_OOP.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = new Database();
    $conn = $db->getConnection();

    // Query user + role
    $stmt = $conn->prepare("
        SELECT u.iduser, u.nama, u.email, u.password, r.idrole, r.nama_role
        FROM user u
        JOIN role_user ru ON u.iduser = ru.iduser
        JOIN role r ON ru.idrole = r.idrole
        WHERE u.email = ? LIMIT 1
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $iduser = $user['iduser'];
        $hashed = $user['password'];

        // cek password
        if ($password === $hashed || password_verify($password, $hashed)) {

            $_SESSION['iduser'] = $iduser;
            $_SESSION['role'] = $user['idrole'];
            $_SESSION['user'] = [
                'nama' => $user['nama'],
                'nama_role' => $user['nama_role']
            ];


            // 🔽 Logika role yang sudah ada
            if ($user['idrole'] == 1) {
                header("Location: ../views/admin/admin_dashboard.php");
                exit;
            } elseif ($user['idrole'] == 4) {
                header("Location: ../views/resepsionis/resepsionis_dashboard.php");
                exit;
            } elseif ($user['idrole'] == '6') {
                header("Location: ../views/dokter/dokter_dashboard.php");
                exit;
            } elseif ($user['idrole'] == '7') {
                header("Location: ../views/perawat/perawat_dashboard.php");
                exit;
            } elseif ($user['idrole'] == '8') {
                header("Location: ../views/pemilik/dashboard_pemilik.php");
                exit;

            } else {
                $error = "Role tidak dikenali.";
            }

        } else {
            $error = "Email atau password salah.";
        }
    } else {
        $error = "Email tidak ditemukan.";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Multi-Role</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; }
    .login-box {
      width: 300px; margin: 100px auto; padding: 20px;
      background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input, button {
      width: 100%; padding: 10px; margin: 8px 0;
      border: 1px solid #ccc; border-radius: 4px;
    }
    button {
      background: #3498db; color: white; border: none;
      cursor: pointer;
    }
    .error {
      color: red; margin-top: 10px; text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>🔑 Login Sistem</h2>
    <form method="POST">
      <input type="text" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <?php if (!empty($error)): ?>
      <p class="error"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
