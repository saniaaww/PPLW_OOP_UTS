<?php
require_once __DIR__ . '/../models/class.kode_tindakan_terapi_OOP.php';
require_once __DIR__ .'/../config/Database.php';

class KodeTindakanTerapiController {
    private $db;
    private $model;

    public function __construct($db) {
        $this->db = $db;
        $this->model = new KodeTindakanTerapi($db);
    }

    public function index() {
        return $this->model->getAll();
    }

    public function store($kode, $deskripsi, $idkategori, $idkategori_klinis) {
        return $this->model->create($kode, $deskripsi, $idkategori, $idkategori_klinis);
    }

    public function edit($id) {
        return $this->model->getById($id);
    }

    public function update($id, $data) {
    $stmt = $this->db->prepare("
        UPDATE kode_tindakan_terapi 
        SET kode = ?, deskripsi_tindakan_terapi = ?, idkategori = ?, idkategori_klinis = ?
        WHERE idkode_tindakan_terapi = ?
    ");
    $stmt->bind_param("ssiii", 
        $data['kode'], 
        $data['deskripsi_tindakan_terapi'], 
        $data['idkategori'], 
        $data['idkategori_klinis'], 
        $id
    );
    return $stmt->execute();
}

    public function delete($id) {
        return $this->model->delete($id);
    }

    public function getById($id) {
    $stmt = $this->db->prepare("SELECT * FROM kode_tindakan_terapi WHERE idkode_tindakan_terapi = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
    }

    public function getAllKodeTindakan() {
    return $this->model->getAll();
  }

}
?>
