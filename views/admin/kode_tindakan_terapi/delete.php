<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/KodeTindakanTerapiController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new KodeTindakanTerapiController($db);

if (isset($_GET['id'])) {
    $controller->delete($_GET['id']);
}
header("Location: index.php");
exit;
?>
