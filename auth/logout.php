<?php

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: ../views/RSHP/home.php");
exit();
?>
