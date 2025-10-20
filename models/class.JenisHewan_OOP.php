<?php
class JenisHewan {
    private $db;
    private $table = "jenis_hewan";

    public function __construct($db) {
        $this->db = $db;
    }

    // Ambil semua data
    public function read() {
        $sql = "SELECT * FROM " . $this->table;
        return $this->db->query($sql);
    }

    // Cari by ID
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE idjenis_hewan=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Tambah data
    public function create($nama_jenis_hewan) {
        $stmt = $this->db->prepare("INSERT INTO " . $this->table . " (nama_jenis_hewan) VALUES (?)");
        $stmt->bind_param("s", $nama_jenis_hewan);
        return $stmt->execute();
    }

    // Update data
    public function update($id, $nama_jenis_hewan) {
        $stmt = $this->db->prepare("UPDATE " . $this->table . " SET nama_jenis_hewan=? WHERE idjenis_hewan=?");
        $stmt->bind_param("si", $nama_jenis_hewan, $id);
        return $stmt->execute();
    }

    // Hapus data
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM " . $this->table . " WHERE idjenis_hewan=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
