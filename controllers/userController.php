<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/class.User_OOP.php";

class UserController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function index() {
        return $this->user->read();
    }

    public function store($nama, $email, $password) {
        $this->user->nama = $nama;
        $this->user->email = $email;
        $this->user->password = password_hash($password, PASSWORD_DEFAULT);
        return $this->user->create();
    }

    public function edit($id, $nama, $email, $password) {
        $this->user->id = $id;
        $this->user->nama = $nama;
        $this->user->email = $email;
        $this->user->password = password_hash($password, PASSWORD_DEFAULT);
        return $this->user->update();
    }

    public function destroy($id) {
        $this->user->id = $id;
        return $this->user->delete();
    }

    public function getAllDokter() {
    $sql = "
        SELECT u.iduser, u.nama
        FROM user u
        JOIN role_user ru ON u.iduser = ru.iduser
        JOIN role r ON ru.idrole = r.idrole
        WHERE r.nama_role = 'Dokter'
    ";
    return $this->db->query($sql);
    }
}
