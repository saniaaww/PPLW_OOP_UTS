<?php
require_once __DIR__."/../models/class.RekamMedis_OOP.php";
require_once __DIR__."/../models/class.DetailRekamMedis_OOP.php";
require_once __DIR__."/../models/class.kode_tindakan_terapi_OOP.php";

class RekamMedisController {
    private $rekamMedis;
    private $detail;
    private $kode;

    public function __construct($db) {
        $this->rekamMedis = new RekamMedis($db);
        $this->detail = new DetailRekamMedis($db);
        $this->kode = new KodeTindakanTerapi($db);
    }

    // ========== REKAM MEDIS ==========
    
    // Tampilkan rekam medis berdasarkan reservasi
    public function index($idreservasi) {
        return $this->rekamMedis->getByReservasi($idreservasi);
    }

    // Tambah rekam medis baru
    public function createRekamMedis($data) {
        return $this->rekamMedis->create($data);
    }
    
    // Update rekam medis
    public function updateRekamMedis($id, $data) {
        return $this->rekamMedis->update($id, $data);
    }
    
    // Hapus rekam medis
    public function deleteRekamMedis($id) {
        return $this->rekamMedis->delete($id);
    }

    // ========== DETAIL & TINDAKAN TERAPI ==========
    
    // Tampilkan detail rekam medis
    public function detail($id) {
        $rekam = $this->rekamMedis->getById($id);
        $details = $this->detail->getByRekamMedis($id);
        $tindakans = $this->kode->getAll();
        
        return [
            'rekam' => $rekam,
            'details' => $details,
            'tindakans' => $tindakans
        ];
    }
    
    // Tambah tindakan terapi
    public function addTindakan($data) {
        return $this->detail->create($data);
    }
    
    // Update tindakan terapi
    public function updateTindakan($id, $data) {
        return $this->detail->update($id, $data);
    }
    
    // Hapus tindakan terapi
    public function deleteTindakan($id) {
        return $this->detail->delete($id);
    }

    // Tambah method ini di RekamMedisController.php
    public function getAllRekamMedis() {
    return $this->rekamMedis->getAll();
    }
}
?>