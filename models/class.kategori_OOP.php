<?php
require_once __DIR__ . '/../config/Database.php';

class Kategori {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $result = $this->db->query("SELECT * FROM kategori ORDER BY idkategori ASC");
        return $result;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kategori WHERE idkategori=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($id, $nama) {
        $stmt = $this->db->prepare("INSERT INTO kategori (idkategori, nama_kategori) VALUES (?, ?)");
        $stmt->bind_param("is", $id, $nama);
        return $stmt->execute();
    }

    public function update($id, $nama) {
        $stmt = $this->db->prepare("UPDATE kategori SET nama_kategori=? WHERE idkategori=?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM kategori WHERE idkategori=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
