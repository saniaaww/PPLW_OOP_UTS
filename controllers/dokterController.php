<?php
require_once '../../config/Database.php';
require_once '../../controllers/DokterController.php';
require_once __DIR__ . '../../models/class.DetailRekamMedis_OOP.php';

class DokterController {  
    private $db; 
    private $detail;


    public function __construct($db) {
        $this->db = $db;
        $this->detail = new DetailRekamMedis($db);
    }

    public function getAllDetail() {
        return $this->detail->getAll();
    }

    public function getAllRekamMedis() {
    $query = "SELECT * FROM rekam_medis ORDER BY created_at DESC";
    return $this->db->query($query);
    }


    public function getRekamMedisById($id) {
    $query = "SELECT rm.*, td.no_urut, td.waktu_daftar, p.nama AS nama_pet, u.nama AS nama_pemilik, d.nama AS nama_dokter
              FROM rekam_medis rm
              JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
              JOIN pet p ON td.idpet = p.idpet
              JOIN user u ON p.idpemilik = u.iduser
              JOIN user d ON rm.dokter_pemeriksa = d.iduser
              WHERE rm.idrekam_medis = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
    }

    public function getDetailByRekam($id) {
    return $this->detail->getByRekamMedis($id);
    }

    public function detailRekamMedis($id) {
    $rekam = $this->getRekamMedisById($id);         // ✅ panggil dari controller
    $detailList = $this->getDetailByRekam($id);     // ✅ panggil dari controller
    return ['rekam' => $rekam, 'detailList' => $detailList];
    }
    
}


