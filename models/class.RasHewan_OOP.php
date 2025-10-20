<?php
// models/class.RasHewan_OOP.php
class RasHewan {
    private $db;
    private $table = "ras_hewan";

    public function __construct($db) {
        $this->db = $db;
    }

    // READ (mengembalikan mysqli_result supaya view bisa fetch_assoc())
    public function read() {
        $sql = "SELECT r.idras_hewan, r.nama_ras, r.idjenis_hewan, j.nama_jenis_hewan
                FROM {$this->table} r
                JOIN jenis_hewan j ON r.idjenis_hewan = j.idjenis_hewan
                ORDER BY r.idras_hewan ASC";
        return $this->db->query($sql);
    }

    // FIND by id (mengembalikan associative array)
    public function find($idras_hewan) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE idras_hewan = ?");
        $stmt->bind_param("i", $idras_hewan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // CREATE
    public function create($nama_ras, $idjenis_hewan) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (nama_ras, idjenis_hewan) VALUES (?, ?)");
        $stmt->bind_param("si", $nama_ras, $idjenis_hewan);
        return $stmt->execute();
    }

    // UPDATE
    public function update($idras_hewan, $nama_ras, $idjenis_hewan) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET nama_ras = ?, idjenis_hewan = ? WHERE idras_hewan = ?");
        $stmt->bind_param("sii", $nama_ras, $idjenis_hewan, $idras_hewan);
        return $stmt->execute();
    }

    // DELETE
    public function delete($idras_hewan) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE idras_hewan = ?");
        $stmt->bind_param("i", $idras_hewan);
        return $stmt->execute();
    }

    // Untuk dropdown: ambil semua jenis_hewan (kembalikan mysqli_result)
    public function getJenisHewan() {
        $sql = "SELECT idjenis_hewan, nama_jenis_hewan FROM jenis_hewan ORDER BY nama_jenis_hewan ASC";
        return $this->db->query($sql);
    }
}
