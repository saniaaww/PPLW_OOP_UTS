<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/JenisHewanController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new JenisHewanController($db);

$id = $_GET['id'] ?? null;
if ($id && $controller->destroy($id)) {
    header("Location: index.php");
    exit;
} else {
    echo "<div class='alert alert-danger'>Gagal menghapus jenis hewan.</div>";
}
