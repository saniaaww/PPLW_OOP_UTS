<?php
include_once "../../../config/database.php";
include_once "../../../models/class.User_OOP.php";

$db = (new Database())->getConnection();
$user = new User($db);

if (!isset($_GET['id'])) header("Location: index.php");

$user->iduser = $_GET['id'];

if ($user->delete()) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus user.";
}
