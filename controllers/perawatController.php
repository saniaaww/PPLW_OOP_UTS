<?php
require_once __DIR__ . '/../models/class.RekamMedis_OOP.php';
require_once __DIR__ . '/../models/class.DetailRekamMedis_OOP.php';
require_once __DIR__ . '/../models/class.kode_tindakan_terapi_OOP.php';
require_once __DIR__ . '/../models/class.TemuDokter_OOP.php';

class PerawatController {
    private $db;
    private $rekamMedis;
    private $detailRekam;
    private $tindakan;
    private $temuDokter;

    public function __construct($db) {
        $this->db = $db;
        $this->rekamMedis = new RekamMedis($db);
        $this->detailRekam = new DetailRekamMedis($db);
        $this->tindakan = new KodeTindakanTerapi($db);
        $this->temuDokter = new TemuDokter($db);
    }

    // ===== REKAM MEDIS =====
     public function getAllRekamMedis() {
    $query = "SELECT * FROM rekam_medis ORDER BY created_at DESC";
    return $this->db->query($query);
    }

    public function getRekamMedisById($id) {
        return $this->rekamMedis->getById($id);
    }

    public function getByReservasi($idreservasi_dokter) {
        return $this->rekamMedis->getByReservasi($idreservasi_dokter);
    }

    public function createRekamMedis($data) {
        // Cek apakah sudah ada rekam medis untuk reservasi ini
        $existing = $this->rekamMedis->getByReservasi($data['idreservasi_dokter']);
        if ($existing && $existing->num_rows > 0) {
            echo "<script>alert('❌ Rekam medis sudah ada untuk reservasi ini'); window.location='index.php';</script>";
            return false;
        }

        $this->rekamMedis->create([
            'idreservasi_dokter' => $data['idreservasi_dokter'],
            'anamnesa' => $data['anamnesa'],
            'temuan_klinis' => $data['temuan_klinis'],
            'diagnosa' => $data['diagnosa'],
            'dokter_pemeriksa' => $data['dokter_pemeriksa']
        ]);

        echo "<script>alert('✅ Rekam medis berhasil ditambahkan'); window.location='index.php';</script>";
        return true;
    }

    public function updateRekamMedis($id, $data) {
        return $this->rekamMedis->update($id, $data);
    }

    public function deleteRekamMedis($id) {
        return $this->rekamMedis->delete($id);
    }

    public function getFilteredRekamMedis($keyword = '', $status = '') {
        $sql = "
            SELECT rm.*, td.no_urut, td.waktu_daftar, td.status,
                   p.nama AS nama_pet, pm.no_wa, pm.alamat
            FROM rekam_medis rm
            JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
            JOIN pet p ON td.idpet = p.idpet
            JOIN pemilik pm ON p.idpemilik = pm.idpemilik
            WHERE 1=1
        ";

        if ($keyword !== '') {
            $sql .= " AND p.nama LIKE '%$keyword%'";
        }
        if ($status !== '') {
            $sql .= " AND td.status = '$status'";
        }

        $sql .= " ORDER BY td.waktu_daftar ASC";
        return $this->db->query($sql);
    }


    // ===== DETAIL REKAM MEDIS =====
    public function getDetailByRekam($id) {
    $sql = "
        SELECT dr.detail,
               dr.idrekam_medis,
               kt.kode,
               kt.deskripsi_tindakan_terapi
        FROM detail_rekam_medis dr
        JOIN kode_tindakan_terapi kt ON dr.idkode_tindakan_terapi = kt.idkode_tindakan_terapi
        WHERE dr.idrekam_medis = ?
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result();
}

    public function createDetail($data) {
        return $this->detailRekam->create($data);
    }

    public function updateDetail($id, $data) {
        return $this->detailRekam->update($id, $data);
    }

    public function deleteDetail($id) {
        return $this->detailRekam->delete($id);
    }

    // ===== KODE TINDAKAN TERAPI =====
    public function getAllTindakan() {
        return $this->tindakan->getAll();
    }

    public function getTindakanById($id) {
        return $this->tindakan->getById($id);
    }

    // ===== TEMU DOKTER / RESERVASI =====
    public function getAllTemuDokter() {
        return $this->temuDokter->read();
    }

    public function getReservasiTanpaRekamMedis() {
        $sql = "
            SELECT td.idreservasi_dokter, td.no_urut, td.waktu_daftar,
                   p.nama AS nama_pet, pm.no_wa, pm.alamat
            FROM temu_dokter td
            JOIN pet p ON td.idpet = p.idpet
            JOIN pemilik pm ON p.idpemilik = pm.idpemilik
            LEFT JOIN rekam_medis rm ON td.idreservasi_dokter = rm.idreservasi_dokter
            WHERE td.status = 'A' AND rm.idrekam_medis IS NULL
            ORDER BY td.waktu_daftar ASC
        ";
        return $this->db->query($sql);
    }

    public function getDetailReservasi($id) {
        $sql = "
            SELECT td.*, p.nama AS nama_pet, pm.no_wa, pm.alamat
            FROM temu_dokter td
            JOIN pet p ON td.idpet = p.idpet
            JOIN pemilik pm ON p.idpemilik = pm.idpemilik
            WHERE td.idreservasi_dokter = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAllKodeTindakan() {
    $sql = "SELECT * FROM kode_tindakan_terapi ORDER BY kode ASC";
    return $this->db->query($sql);
    }

    public function addDetailTindakan($data) {
    $stmt = $this->db->prepare("INSERT INTO detail_rekam_medis (idrekam_medis, idkode_tindakan_terapi) VALUES (?, ?)");
    $stmt->bind_param("ii", $data['idrekam_medis'], $data['idkode_tindakan_terapi']);
    return $stmt->execute();
    }

    public function getById($id) {
    $stmt = $this->db->prepare("SELECT * FROM rekam_medis WHERE idrekam_medis = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
}
?>
