<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PerawatController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);

$id = $_GET['id'] ?? null;
if ($id) {
    $controller->deleteRekamMedis($id);
    echo "<script>alert('🗑️ Data berhasil dihapus'); window.location='index.php';</script>";
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location='index.php';</script>";
}
?>