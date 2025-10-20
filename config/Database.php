<?php
class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = 'dedhekAing14';
    private $db   = 'kuliah_PPLW_2025_lr';
    private $port = 3306;
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db, $this->port);
        if ($this->conn->connect_error) {
            die('Koneksi gagal: ' . $this->conn->connect_error);
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>