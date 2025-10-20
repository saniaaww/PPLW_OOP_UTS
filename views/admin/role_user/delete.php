<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new RoleUserController($db);

$id = $_GET['id'] ?? null;
if ($id) {
    $controller->destroy($id);
}

header("Location: index.php");
exit;
