<?php
require_once __DIR__ . '/../config/Database.php';

class KodeTindakanTerapi {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $sql = "SELECT kt.idkode_tindakan_terapi, kt.kode, kt.deskripsi_tindakan_terapi, 
                       k.nama_kategori, kk.nama_kategori_klinis
                FROM kode_tindakan_terapi kt
                LEFT JOIN kategori k ON kt.idkategori = k.idkategori
                LEFT JOIN kategori_klinis kk ON kt.idkategori_klinis = kk.idkategori_klinis
                ORDER BY kt.idkode_tindakan_terapi ASC";
        return $this->db->query($sql);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kode_tindakan_terapi WHERE idkode_tindakan_terapi=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($kode, $deskripsi, $idkategori, $idkategori_klinis) {
        $stmt = $this->db->prepare("INSERT INTO kode_tindakan_terapi (kode, deskripsi_tindakan_terapi, idkategori, idkategori_klinis) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $kode, $deskripsi, $idkategori, $idkategori_klinis);
        return $stmt->execute();
    }

    public function update($id, $kode, $deskripsi, $idkategori, $idkategori_klinis) {
        $stmt = $this->db->prepare("UPDATE kode_tindakan_terapi SET kode=?, deskripsi_tindakan_terapi=?, idkategori=?, idkategori_klinis=? WHERE idkode_tindakan_terapi=?");
        $stmt->bind_param("ssiii", $kode, $deskripsi, $idkategori, $idkategori_klinis, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM kode_tindakan_terapi WHERE idkode_tindakan_terapi=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
