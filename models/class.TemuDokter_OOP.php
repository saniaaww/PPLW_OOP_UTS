<?php
class TemuDokter {
    private $db;
    private $table = "temu_dokter";

    public function __construct($db) {
        $this->db = $db;
    }

    // Ambil semua data temu dokter (dengan alias yang sesuai untuk view)
    public function read() {
        $sql = "SELECT td.idreservasi_dokter,
                        td.no_urut,
                       p.nama AS nama_pet,
                       td.waktu_daftar,
                       td.status,
                       td.idpet
                

                FROM temu_dokter td
                  LEFT JOIN pet p ON td.idpet = p.idpet
                  LEFT JOIN role_user r ON td.idrole_user = r.idrole_user
                  ORDER BY td.waktu_daftar DESC";
        return $this->db->query($sql);
    }

    // Buat antrian baru (bisa diberikan idrole_user; atau null untuk otomatis)
public function create($idpet, $idrole_user = null) {
    $today = date("Y-m-d");
    $sql = "SELECT MAX(no_urut) as max_urut 
            FROM " . $this->table . " 
            WHERE DATE(waktu_daftar) = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("s", $today);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $no_urut = ($row['max_urut'] ?? 0) + 1;

    // kalau null, isi default role resepsionis (2)
    if ($idrole_user === null) {
        $idrole_user = 16;
    }

    $stmt = $this->db->prepare(
        "INSERT INTO " . $this->table . " 
        (no_urut, waktu_daftar, status, idpet, idrole_user)
        VALUES (?, NOW(), 'A', ?, ?)"
    );
    $stmt->bind_param("iii", $no_urut, $idpet, $idrole_user);

    return $stmt->execute();
}


    // wrapper buat otomatis (lebih readable)
    public function createOtomatis($idpet) {
        return $this->create($idpet, null);
    }
}
