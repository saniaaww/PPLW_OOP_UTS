<?php
require_once __DIR__ . "/class.User_OOP.php";

class Pemilik extends User {
    public $idpemilik;
    public $no_wa;
    public $alamat;
    public $iduser;
    protected $db;

    public function __construct($db) {
        parent::__construct($db);
        $this->db = $db;
    }

    // CREATE
    public function createPemilik($no_wa, $alamat, $iduser) {
        $stmt = $this->db->prepare("INSERT INTO pemilik (no_wa, alamat, iduser) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $no_wa, $alamat, $iduser);
        return $stmt->execute();
    }

    // READ
    public function readPemilik() {
        $sql = "SELECT p.idpemilik, p.no_wa, p.alamat, u.nama 
                FROM pemilik p 
                JOIN user u ON p.iduser = u.iduser";
        return $this->db->query($sql);
    }

    // GET BY ID
    public function getPemilikById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pemilik WHERE idpemilik=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // UPDATE
    public function updatePemilik($idpemilik, $no_wa, $alamat, $iduser) {
        $stmt = $this->db->prepare("UPDATE pemilik SET no_wa=?, alamat=?, iduser=? WHERE idpemilik=?");
        $stmt->bind_param("ssii", $no_wa, $alamat, $iduser, $idpemilik);
        return $stmt->execute();
    }

    // DELETE
    public function deletePemilik($idpemilik) {
        $stmt = $this->db->prepare("DELETE FROM pemilik WHERE idpemilik=?");
        $stmt->bind_param("i", $idpemilik);
        return $stmt->execute();
    }

    // Dropdown User
    public function getUsers() {
        $sql = "SELECT iduser, nama FROM user";
        return $this->db->query($sql);
    }
}
?>
