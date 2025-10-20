<?php
class DetailRekamMedis {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    // Ambil detail berdasarkan ID rekam medis
    public function getByRekamMedis($idrekam_medis) {
        $query = "SELECT drm.*, 
                         kt.kode, 
                         kt.deskripsi_tindakan_terapi,
                         k.nama_kategori,
                         kk.nama_kategori_klinis
                  FROM detail_rekam_medis drm
                  INNER JOIN kode_tindakan_terapi kt ON drm.idkode_tindakan_terapi = kt.idkode_tindakan_terapi
                  LEFT JOIN kategori k ON kt.idkategori = k.idkategori
                  LEFT JOIN kategori_klinis kk ON kt.idkategori_klinis = kk.idkategori_klinis
                  WHERE drm.idrekam_medis = ?
                  ORDER BY drm.iddetail_rekam_medis DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $idrekam_medis);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    // Tambah detail tindakan terapi
    public function create($data) {
        $query = "INSERT INTO detail_rekam_medis (idrekam_medis, idkode_tindakan_terapi, detail) 
                  VALUES (?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iis", 
            $data['idrekam_medis'],
            $data['idkode_tindakan_terapi'],
            $data['detail']
        );
        
        return $stmt->execute();
    }
    
    // Update detail tindakan terapi
    public function update($id, $data) {
        $query = "UPDATE detail_rekam_medis 
                  SET idkode_tindakan_terapi = ?, detail = ?
                  WHERE iddetail_rekam_medis = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("isi", 
            $data['idkode_tindakan_terapi'],
            $data['detail'],
            $id
        );
        
        return $stmt->execute();
    }
    
    // Hapus detail tindakan terapi
    public function delete($id) {
        $query = "DELETE FROM detail_rekam_medis WHERE iddetail_rekam_medis = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAll() {
    $query = "SELECT drm.*, 
                     kt.kode, 
                     kt.deskripsi_tindakan_terapi,
                     k.nama_kategori,
                     kk.nama_kategori_klinis
              FROM detail_rekam_medis drm
              INNER JOIN kode_tindakan_terapi kt ON drm.idkode_tindakan_terapi = kt.idkode_tindakan_terapi
              LEFT JOIN kategori k ON kt.idkategori = k.idkategori
              LEFT JOIN kategori_klinis kk ON kt.idkategori_klinis = kk.idkategori_klinis
              ORDER BY drm.iddetail_rekam_medis DESC";

    return $this->db->query($query);
}
}
?>