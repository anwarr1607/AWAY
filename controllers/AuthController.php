<?php
require_once __DIR__ . '/../models/Auth.php';

class AuthController {
    private Auth $auth;

    public function __construct() {
        $this->auth = new Auth();
    }

    public function login(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $role     = $_POST['role'] ?? 'petugas';

            if (empty($username) || empty($password)) {
                $_SESSION['error'] = 'Username dan password wajib diisi';
                header('Location: ' . BASE_URL . 'index.php');
                exit;
            }

            if ($role === 'siswa') {
                $user = $this->auth->do_login_siswa($username, $password);
                if ($user) {
                    $_SESSION['user']     = $user;
                    $_SESSION['role']     = 'siswa';
                    $_SESSION['id_user']  = $user['id_siswa'];
                    header('Location: ' . BASE_URL . 'views/siswa/dashboard.php');
                    exit;
                }
            } else {
                $user = $this->auth->do_login($username, $password);
                if ($user) {
                    $_SESSION['user']    = $user;
                    $_SESSION['role']    = $user['role'];
                    $_SESSION['id_user'] = $user['id_petugas'];
                    $redirect = $user['role'] === 'admin' ? 'views/admin/dashboard.php' : 'views/petugas/dashboard.php';
                    header('Location: ' . BASE_URL . $redirect);
                    exit;
                }
            }

            $_SESSION['error'] = 'Username atau password salah';
            header('Location: ' . BASE_URL . 'index.php');
            exit;
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}
