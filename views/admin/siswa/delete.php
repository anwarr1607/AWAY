<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Siswa.php';

try {
    (new Siswa())->delete((int)$_POST['id']);
    $_SESSION['success'] = 'Data siswa berhasil dihapus';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Gagal menghapus: data terkait pembayaran masih ada';
}
header('Location: ' . BASE_URL . 'views/admin/siswa/index.php');
exit;
