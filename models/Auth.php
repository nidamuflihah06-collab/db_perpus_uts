<?php
require_once __DIR__ . '/../config/Database.php';

class Auth extends Database {
    private $tableUsers = 'users';

    public function __construct() {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->siapkanTabelUsers();
    }

    private function siapkanTabelUsers() {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->tableUsers} (
                    id_user INT AUTO_INCREMENT PRIMARY KEY,
                    nama_lengkap VARCHAR(100) NOT NULL,
                    username VARCHAR(50) NOT NULL UNIQUE,
                    password_hash VARCHAR(255) NOT NULL,
                    role ENUM('admin', 'pustakawan', 'anggota') NOT NULL DEFAULT 'anggota',
                    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->conn->query($sql);

        $cek = $this->conn->query("SELECT COUNT(*) AS total FROM {$this->tableUsers}");
        $row = $cek ? $cek->fetch_assoc() : ['total' => 0];

        if ((int) $row['total'] === 0) {
            $passAdmin = password_hash('admin123', PASSWORD_DEFAULT);
            $passAnggota = password_hash('anggota123', PASSWORD_DEFAULT);

            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->tableUsers} (nama_lengkap, username, password_hash, role)
                 VALUES (?, ?, ?, ?), (?, ?, ?, ?)"
            );
            $namaAdmin = 'Admin Perpustakaan';
            $userAdmin = 'admin';
            $roleAdmin = 'admin';

            $namaAnggota = 'Anggota Baca';
            $userAnggota = 'anggota';
            $roleAnggota = 'anggota';

            $stmt->bind_param(
                "ssssssss",
                $namaAdmin,
                $userAdmin,
                $passAdmin,
                $roleAdmin,
                $namaAnggota,
                $userAnggota,
                $passAnggota,
                $roleAnggota
            );
            $stmt->execute();
        }
    }

    public function login($username, $password) {
        $usernameBersih = trim($username);
        if ($usernameBersih === '' || $password === '') {
            return false;
        }

        $stmt = $this->conn->prepare(
            "SELECT id_user, nama_lengkap, username, password_hash, role
             FROM {$this->tableUsers}
             WHERE username = ?
             LIMIT 1"
        );
        $stmt->bind_param("s", $usernameBersih);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['auth_user'] = [
                'id_user'      => (int) $user['id_user'],
                'nama_lengkap' => $user['nama_lengkap'],
                'username'     => $user['username'],
                'role'         => $user['role'],
            ];
            return true;
        }
        return false;
    }

    public function logout() {
        unset($_SESSION['auth_user']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public function isLoggedIn() {
        return !empty($_SESSION['auth_user']);
    }

    public function currentUser() {
        return $_SESSION['auth_user'] ?? null;
    }

    public function currentRole() {
        return $_SESSION['auth_user']['role'] ?? 'guest';
    }
}