<?php
require_once __DIR__ . '/../config/Database.php';

class KategoriKlinis {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $result = $this->db->query("SELECT * FROM kategori_klinis ORDER BY idkategori_klinis ASC");
        return $result;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kategori_klinis WHERE idkategori_klinis=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($id, $nama) {
        $stmt = $this->db->prepare("INSERT INTO kategori_klinis (idkategori_klinis, nama_kategori_klinis) VALUES (?, ?)");
        $stmt->bind_param("is", $id, $nama);
        return $stmt->execute();
    }

    public function update($id, $nama) {
        $stmt = $this->db->prepare("UPDATE kategori_klinis SET nama_kategori_klinis=? WHERE idkategori_klinis=?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM kategori_klinis WHERE idkategori_klinis=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
