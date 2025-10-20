<?php
require_once __DIR__ . '/../../../config/Database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['idreservasi_dokter'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($id && $status) {
        $stmt = $db->prepare("UPDATE temu_dokter SET status = ? WHERE idreservasi_dokter = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}
header("Location: index.php");
exit;