<?php
require_once __DIR__ . '/../models/class.Pemilik_OOP.php';
require_once __DIR__ .'/../models/class.pet_OOP.php';
require_once __DIR__ .'/../models/class.RekamMedis_OOP.php';
require_once __DIR__ .'/../models/class.DetailRekamMedis_OOP.php';
require_once __DIR__ . '/../models/class.Reservasi_OOP.php';

class PemilikController {
    private $pemilik;
    private $pet;
    private $reservasi;
    private $rekam;
    private $detail;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->pemilik = new Pemilik($db);
        $this->pet = new Pet($db);
        $this->reservasi = new Reservasi($db);
        $this->rekam = new RekamMedis($db);
        $this->detail = new DetailRekamMedis($db);
    }

   public function getPetByPemilik($iduser) {
    $query = "SELECT p.nama, p.tanggal_lahir, p.warna_tanda, p.jenis_kelamin, r.nama_ras
              FROM pet p
              JOIN ras_hewan r ON p.idras_hewan = r.idras_hewan
              JOIN pemilik pm ON p.idpemilik = pm.idpemilik
              WHERE pm.iduser = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $iduser);
    $stmt->execute();
    return $stmt->get_result();
    }

    public function getRekamMedisByPemilik($iduser) {
    $query = "SELECT rm.idrekam_medis, rm.anamnesa, rm.diagnosa, rm.temuan_klinis,
                     rm.created_at, td.waktu_daftar, p.nama AS nama_pet
              FROM rekam_medis rm
              JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
              JOIN pet p ON td.idpet = p.idpet
              JOIN pemilik pm ON p.idpemilik = pm.idpemilik
              WHERE pm.iduser = ?
              ORDER BY td.waktu_daftar DESC";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $iduser);
    $stmt->execute();
    return $stmt->get_result();
    }

    public function getDetailByRekam($idrekam_medis) {
        return $this->detail->getByRekamMedis($idrekam_medis);
    }


    public function index() {
        return $this->pemilik->readPemilik();
    }

    public function create($no_wa, $alamat, $iduser) {
        return $this->pemilik->createPemilik($no_wa, $alamat, $iduser);
    }

    public function edit($id) {
        return $this->pemilik->getPemilikById($id);
    }

    public function update($idpemilik, $no_wa, $alamat, $iduser) {
        return $this->pemilik->updatePemilik($idpemilik, $no_wa, $alamat, $iduser);
    }

    public function delete($id) {
        return $this->pemilik->deletePemilik($id);
    }

    public function getUsers() {
        return $this->pemilik->getUsers();
    }

    public function getReservasiByPemilik($iduser) {
    $query = "SELECT td.no_urut, td.waktu_daftar, td.status, p.nama AS nama_pet
              FROM temu_dokter td
              JOIN pet p ON td.idpet = p.idpet
              JOIN pemilik pm ON p.idpemilik = pm.idpemilik
              WHERE pm.iduser = ?
              ORDER BY td.waktu_daftar DESC";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $iduser);
    $stmt->execute();
    return $stmt->get_result();
}
}
?>
