<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PerawatController.php';

$db = (new Database())->getConnection();
$controller = new PerawatController($db);

$id = $_GET['id'] ?? null;

if ($id) {
    $detail = $controller->getDetailById($id);

    if ($detail) {
        $idrekam = $detail['idrekam_medis'];
        $controller->deleteDetailTindakan($id);
        echo "<script>alert('🗑️ Tindakan berhasil dihapus'); window.location='../../rekam_medis/detail.php?id=$idrekam';</script>";
    } else {
        echo "<script>alert('⚠️ Data tidak ditemukan'); window.location='../../rekam_medis/index.php';</script>";
    }
} else {
    echo "<script>alert('⚠️ ID tidak valid'); window.location='../../rekam_medis/index.php';</script>";
}
?>