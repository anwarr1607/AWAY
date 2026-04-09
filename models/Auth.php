<?php
require_once __DIR__ . '/BaseModel.php';

class Auth extends BaseModel {
    protected string $table = 'petugas';

    /**
     * Login untuk petugas/admin
     */
    public function do_login(string $username, string $password): array|false {
        // Cegah SQL injection dengan prepared statement
        $stmt = $this->db->prepare(
            "SELECT * FROM petugas WHERE username = ? AND is_active = 1 LIMIT 1"
        );
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    /**
     * Login untuk siswa
     */
    public function do_login_siswa(string $username, string $password): array|false {
        $stmt = $this->db->prepare(
            "SELECT s.*, k.nama_kelas FROM siswa s
             JOIN kelas k ON s.id_kelas = k.id_kelas
             WHERE s.username = ? AND s.is_active = 1 LIMIT 1"
        );
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
