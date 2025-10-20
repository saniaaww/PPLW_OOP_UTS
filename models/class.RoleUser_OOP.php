<?php
class RoleUser {
    private $db;
    private $table = "role_user";

    public function __construct($db) {
        $this->db = $db;
    }

    // CREATE
    public function create($iduser, $idrole, $status) {
        $stmt = $this->db->prepare("INSERT INTO $this->table (iduser, idrole, status) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $iduser, $idrole, $status);
        return $stmt->execute();
    }

    // READ (join biar dapet nama user + nama role)
    public function read() {
        $query = "SELECT ru.idrole_user, u.nama as nama_user, r.nama_role, ru.status, ru.iduser, ru.idrole
                  FROM $this->table ru
                  JOIN user u ON ru.iduser = u.iduser
                  JOIN role r ON ru.idrole = r.idrole";
        return $this->db->query($query);
    }

    // UPDATE
    public function update($idrole_user, $iduser, $idrole, $status) {
        $stmt = $this->db->prepare("UPDATE $this->table SET iduser=?, idrole=?, status=? WHERE idrole_user=?");
        $stmt->bind_param("iiii", $iduser, $idrole, $status, $idrole_user);
        return $stmt->execute();
    }

    // DELETE
    public function delete($idrole_user) {
        $stmt = $this->db->prepare("DELETE FROM $this->table WHERE idrole_user=?");
        $stmt->bind_param("i", $idrole_user);
        return $stmt->execute();
    }

    // FIND (ambil data by id)
    public function find($idrole_user) {
        $stmt = $this->db->prepare("SELECT * FROM $this->table WHERE idrole_user=?");
        $stmt->bind_param("i", $idrole_user);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Untuk dropdown
    public function getUsers() {
        return $this->db->query("SELECT * FROM user");
    }

    public function getRoles() {
        return $this->db->query("SELECT * FROM role");
    }
}
