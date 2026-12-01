<?php
require_once __DIR__ . '/../config/Database.php';

class Buku extends Database {
    public function ambilSemuaBuku() {
        $sql = "SELECT buku.*, kategori.nama_kategori, kategori.rak_lokasi
                FROM buku
                INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
                ORDER BY buku.id_buku DESC";
        return $this->conn->query($sql);
    }

    public function cariBukuById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM buku WHERE id_buku = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahBuku($kode, $judul, $penulis, $stok, $id_kategori) {
        $stmt = $this->conn->prepare("INSERT INTO buku (kode_buku, judul_buku, penulis, stok, id_kategori) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $kode, $judul, $penulis, $stok, $id_kategori);
        return $stmt->execute();
    }

    public function updateBuku($id, $kode, $judul, $penulis, $stok, $id_kategori) {
        $stmt = $this->conn->prepare(
            "UPDATE buku
             SET kode_buku = ?, judul_buku = ?, penulis = ?, stok = ?, id_kategori = ?
             WHERE id_buku = ?"
        );
        $stmt->bind_param("sssiii", $kode, $judul, $penulis, $stok, $id_kategori, $id);
        return $stmt->execute();
    }

    public function hapusBuku($id) {
        $stmt = $this->conn->prepare("DELETE FROM buku WHERE id_buku = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function cariBuku($keyword) {
        $like = "%" . $keyword . "%";
        $stmt = $this->conn->prepare(
            "SELECT buku.*, kategori.nama_kategori, kategori.rak_lokasi
             FROM buku
             INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
             WHERE buku.judul_buku LIKE ?
                OR buku.kode_buku LIKE ?
                OR buku.penulis LIKE ?
                OR kategori.nama_kategori LIKE ?
             ORDER BY buku.id_buku DESC"
        );
        $stmt->bind_param("ssss", $like, $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    public static function labelStok($jumlah) {
        if ($jumlah > 3) {
            return "<span class='badge bg-success-subtle text-success border border-success-subtle'>Tersedia ($jumlah)</span>";
        } elseif ($jumlah > 0) {
            return "<span class='badge bg-warning-subtle text-warning-emphasis border border-warning-subtle'>Menipis ($jumlah)</span>";
        } else {
            return "<span class='badge bg-danger-subtle text-danger border border-danger-subtle'>Habis</span>";
        }
    }
}