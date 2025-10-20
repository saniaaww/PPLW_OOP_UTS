<?php
class RekamMedis {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    // Ambil rekam medis berdasarkan ID reservasi
    public function getByReservasi($idreservasi) {
        $query = "SELECT rm.*, 
                         td.no_urut,
                         td.waktu_daftar,
                         td.status
                  FROM rekam_medis rm
                  INNER JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
                  WHERE rm.idreservasi_dokter = ?
                  ORDER BY rm.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $idreservasi);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    // Ambil rekam medis berdasarkan ID
    public function getById($id) {
    $query = "SELECT rm.*, 
                td.no_urut,
                td.waktu_daftar,
                td.status,
                p.nama AS nama_pet,
                u.nama AS nama_pemilik,
                d.nama AS nama_dokter
            FROM rekam_medis rm
            INNER JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
            LEFT JOIN pet p ON td.idpet = p.idpet
            LEFT JOIN pemilik pem ON p.idpemilik = pem.idpemilik
            LEFT JOIN user u ON pem.iduser = u.iduser
            LEFT JOIN user d ON rm.dokter_pemeriksa = d.iduser
            WHERE rm.idrekam_medis = ?";
                        
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
    
    // Tambah rekam medis baru
   public function create($data) {
    $query = "INSERT INTO rekam_medis (idreservasi_dokter, anamnesa, temuan_klinis, diagnosa, dokter_pemeriksa)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = $this->db->prepare($query);
    $stmt->bind_param("issss",
        $data['idreservasi_dokter'],
        $data['anamnesa'],
        $data['temuan_klinis'],
        $data['diagnosa'],
        $data['dokter_pemeriksa']
    );

    if ($stmt->execute()) {
        return $this->db->insert_id;
    } else {
        die("Query error: " . $stmt->error);
    }
}

    
    // Update rekam medis
    public function update($id, $data) {
        $query = "UPDATE rekam_medis 
                  SET anamnesa = ?, temuan_klinis = ?, diagnosa = ?
                  WHERE idrekam_medis = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("sssi", 
            $data['anamnesa'],
            $data['temuan_klinis'],
            $data['diagnosa'],
            $id
        );
        
        return $stmt->execute();
    }

    // Hapus rekam medis
    public function delete($id) {
    // Hapus detail terlebih dahulu (foreign key constraint)
    $query1 = "DELETE FROM detail_rekam_medis WHERE idrekam_medis = ?";
    $stmt1 = $this->db->prepare($query1);
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    
    // Hapus rekam medis
    $query2 = "DELETE FROM rekam_medis WHERE idrekam_medis = ?";
    $stmt2 = $this->db->prepare($query2);
    $stmt2->bind_param("i", $id);
    return $stmt2->execute();
    }

    // Tambah method ini di class.RekamMedis_OOP.php
    public function getAll() {
    $query = "SELECT 
                rm.idrekam_medis,
                rm.idreservasi_dokter,
                rm.anamnesa,
                rm.temuan_klinis,
                rm.diagnosa,
                rm.dokter_pemeriksa,
                td.no_urut,
                td.waktu_daftar,
                td.status,
                p.nama AS nama_pet,
                u.nama AS nama_pemilik
              FROM rekam_medis rm
              INNER JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
              LEFT JOIN pet p ON td.idpet = p.idpet
              LEFT JOIN pemilik pem ON p.idpemilik = pem.idpemilik
              LEFT JOIN user u ON pem.iduser = u.iduser
              ORDER BY td.waktu_daftar ASC";

    $result = $this->db->query($query);
    if ($result === false) {
        echo "SQL Error: " . $this->db->error;
        return false;
    }
    return $result;
}

public function getByPemilik($idpemilik) {
        $query = "SELECT rm.*, p.nama AS nama_pet, td.waktu_daftar
                  FROM rekam_medis rm
                  JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
                  JOIN pet p ON td.idpet = p.idpet
                  WHERE p.idpemilik = ?
                  ORDER BY rm.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $idpemilik);
        $stmt->execute();
        return $stmt->get_result();
    }

   


}
?>