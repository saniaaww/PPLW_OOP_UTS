<?php
class Database1 {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = 'dedhekAing14';
    private $db   = 'kuliah_PPLW_2025_lr';
    private $port = 3306;
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db, $this->port);
        if ($this->conn->connect_error) {
            die('Koneksi gagal: ' . $this->conn->connect_error);
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}

class UserManager {
    private $db;
    public function __construct($db) {
        $this->db = $db;
    }
    public function addUser($nama, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO user (nama, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('sss', $nama, $email, $hash);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function editUser($id, $nama, $email) {
        $sql = "UPDATE user SET nama = ?, email = ? WHERE iduser = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssi', $nama, $email, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function getUser($id) {
        $sql = "SELECT * FROM user WHERE iduser = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    public function getAllUsers() {
        $sql = "SELECT iduser, nama, email FROM user";
        $result = $this->db->query($sql);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }

    public function resetPassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET password=? WHERE iduser=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('si', $hash, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
