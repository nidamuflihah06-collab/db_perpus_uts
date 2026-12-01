<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbName = "db_perpus_uts";

    protected $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbName);
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
    }
}