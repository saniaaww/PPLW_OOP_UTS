<?php
// controllers/ResepsionisController.php
require_once __DIR__ . '/../models/class.TemuDokter_OOP.php';
require_once __DIR__ . '/../models/class.Pemilik_OOP.php';
require_once __DIR__ . '/../models/class.Pet_OOP.php';

class ResepsionisController {
    private $temuDokter;
    private $pemilik;
    private $pet;
    private $db;

    public function __construct($db) {
        $this->db = $db; // penting: simpan koneksi
        $this->temuDokter = new TemuDokter($db);
        $this->pemilik = new Pemilik($db);
        $this->pet = new Pet($db);
    }

    // Menampilkan semua daftar temu dokter (delegasi ke model)
    public function index() {
    $sql = "
        SELECT 
            td.idreservasi_dokter,
            td.no_urut,
            td.waktu_daftar,
            td.status,
            p.nama AS nama_pet,
            pm.no_wa,
            pm.alamat
        FROM temu_dokter td
        JOIN pet p ON td.idpet = p.idpet
        JOIN pemilik pm ON p.idpemilik = pm.idpemilik
        ORDER BY td.waktu_daftar DESC";
    return $this->db->query($sql);
    }
    

    // Daftar antrian baru (pakai model)
    public function daftarTemuDokter($idpet, $idrole_user = null) {
        return $this->temuDokter->create($idpet, $idrole_user);
    }

    // Ambil semua user/pemilik untuk dropdown
    public function getUsers() {
        return $this->pemilik->getUsers();
    }

    // Ambil semua pet untuk dropdown
    public function getPet() {
        return $this->pet->getAll();
    }
}
