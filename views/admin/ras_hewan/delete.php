<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/RasHewanController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new RasHewanController($db);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $controller->destroy($id);
}

header("Location: index.php");
exit;
