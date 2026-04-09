<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/helpers.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Auto-login sebagai admin langsung ke dashboard
if (!isset($_SESSION['user'])) {
    require_once __DIR__ . '/models/Auth.php';
    $auth = new Auth();
    $user = $auth->do_login('admin', 'password');
    if ($user) {
        $_SESSION['user']    = $user;
        $_SESSION['role']    = $user['role'];
        $_SESSION['id_user'] = $user['id_petugas'];
    }
}

$redirect = ['admin'=>'views/admin/dashboard.php','petugas'=>'views/petugas/dashboard.php','siswa'=>'views/siswa/dashboard.php'];
header('Location: ' . BASE_URL . ($redirect[$_SESSION['role']] ?? 'views/admin/dashboard.php'));
exit;
