<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: ../../auth/login_OOP.php");
    exit;
}
?>

    <!DOCTYPE html>
    <html>
        <head>
            <title>Dashboard Admin</title>
        </head>
        <body>
        <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Navbar Menu</title>
    </head>
    <body>
        <table width="100%" cellpadding="20" bgcolor="#1ebce3ff">
            <tr>
                <td align="left">
                    <img src="../../gambar/Logo UNAIR BIRU.png" alt="Logo UNAIR" height="80">
                </td>
                <td align="right"> 
                    <a href="data_master.php" style="color:black; text-decoration:none;">Data Master</a> |
                    <a href="../../auth/logout.php" style="color:black; text-decoration:none;">Logout</a>
                </td>
            </tr>
        </table>
    </body>
    </html>


    <?php
    if (isset($_SESSION['user']['nama_role']))
    $nama = isset($_SESSION['user']['nama']) ? htmlspecialchars($_SESSION['user']['nama']) : 'Pengguna';
    $role = isset($_SESSION['user']['nama_role']) ? htmlspecialchars($_SESSION['user']['nama_role']) : 'Role tidak diketahui';


    echo "<h2>Halo, {$nama} 👋</h2>"; 
    echo "<p>Selamat datang di halaman {$role}</p>";
    ?>

</html>



