<?php
require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../controllers/PetController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new PetController($db);

$id = $_GET['id'];
$controller->destroy($id);

header("Location: index.php");
exit;
