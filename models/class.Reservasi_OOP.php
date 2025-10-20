<?php
class Reservasi {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getByPemilik($idpemilik) {
        $query = "SELECT td.*, p.nama AS nama_pet
                  FROM temu_dokter td
                  JOIN pet p ON td.idpet = p.idpet
                  WHERE p.idpemilik = ?
                  ORDER BY td.waktu_daftar DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $idpemilik);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>