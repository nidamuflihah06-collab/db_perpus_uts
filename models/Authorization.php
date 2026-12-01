<?php
class Authorization {
    private $role;
    protected $allowedWriteRoles = ['admin', 'pustakawan'];
    public static $roleLabels = [
        'admin'      => 'Administrator',
        'pustakawan' => 'Pustakawan',
        'anggota'    => 'Anggota',
        'guest'      => 'Pengunjung',
    ];

    public function __construct($role = 'guest') {
        $this->role = $role ?: 'guest';
    }

    public function getRole() {
        return $this->role;
    }

    public function canManageData() {
        return in_array($this->role, $this->allowedWriteRoles, true);
    }

    public function canDeleteData() {
        return $this->role === 'admin';
    }

    public static function formatRole($role) {
        return self::$roleLabels[$role] ?? ucfirst((string) $role);
    }
}