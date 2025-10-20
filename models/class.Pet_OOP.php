<?php
class Pet {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

   public function getAll() {
    $query = "SELECT p.*, u.nama AS nama_user, pem.no_wa, pem.alamat, ras.nama_ras
              FROM pet p
              JOIN pemilik pem ON p.idpemilik = pem.idpemilik
              JOIN user u ON pem.iduser = u.iduser
              JOIN ras_hewan ras ON p.idras_hewan = ras.idras_hewan";
    return $this->db->query($query);
    }

    public function getById($id) {
        $query = "SELECT * FROM pet WHERE idpet = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nama, $tanggal_lahir, $warna_tanda, $jenis_kelamin, $idpemilik, $idras_hewan) {
        $query = "INSERT INTO pet (nama, tanggal_lahir, warna_tanda, jenis_kelamin, idpemilik, idras_hewan) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssssii", $nama, $tanggal_lahir, $warna_tanda, $jenis_kelamin, $idpemilik, $idras_hewan);
        return $stmt->execute();
    }

    public function update($id, $nama, $tanggal_lahir, $warna_tanda, $jenis_kelamin, $idpemilik, $idras_hewan) {
        $query = "UPDATE pet SET nama=?, tanggal_lahir=?, warna_tanda=?, jenis_kelamin=?, idpemilik=?, idras_hewan=? 
                  WHERE idpet=?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssssiis", $nama, $tanggal_lahir, $warna_tanda, $jenis_kelamin, $idpemilik, $idras_hewan, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM pet WHERE idpet=?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getPemilikList() {
    $query = "SELECT pem.idpemilik, u.nama 
              FROM pemilik pem
              JOIN user u ON pem.iduser = u.iduser";
    return $this->db->query($query);
}

    public function getRasList() {
        $query = "SELECT * FROM ras_hewan";
        return $this->db->query($query);
}

public function getByPemilik($idpemilik) {
    $query = "SELECT p.*, ras.nama_ras
              FROM pet p
              JOIN ras_hewan ras ON p.idras_hewan = ras.idras_hewan
              WHERE p.idpemilik = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $idpemilik);
    $stmt->execute();
    return $stmt->get_result();
}





}
