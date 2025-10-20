<?php
class User {
    private $conn;
    private $table = "user"; 

    public $iduser;   
    public $nama;
    public $email;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create() {
        $query = "INSERT INTO " . $this->table . " (nama, email, password) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $this->nama, $this->email, $this->password);
        return $stmt->execute();
    }

    // READ (semua data)
    public function read() {
        $query = "SELECT * FROM " . $this->table;
        return $this->conn->query($query);
    }

    // READ by ID
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE iduser = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->iduser);
        $stmt->execute();
        return $stmt->get_result();
    }

    // UPDATE
    public function update() {
        $query = "UPDATE " . $this->table . " SET nama=?, email=?, password=? WHERE iduser=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssi", $this->nama, $this->email, $this->password, $this->iduser);
        return $stmt->execute();
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE iduser=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->iduser);
        return $stmt->execute();
    }
}
