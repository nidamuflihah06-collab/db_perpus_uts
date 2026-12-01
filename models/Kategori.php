<?php
require_once __DIR__ . '/../config/Database.php';

class Kategori extends Database {
    function ambilSemuaKategori() {
        $sql = "SELECT * FROM kategori ORDER BY id_kategori ASC";
        return $this->conn->query($sql);
    }

    public function tambahKategori($nama, $rak) {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, rak_lokasi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $rak);
        return $stmt->execute();
    }
}