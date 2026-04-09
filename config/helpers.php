<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';

function requireLogin(string ...$roles): void {
    if (!isset($_SESSION['user'])) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
    if (!empty($roles) && !in_array($_SESSION['role'], $roles)) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function flash(string $type = 'success'): string {
    if (!isset($_SESSION[$type])) return '';
    $msg = $_SESSION[$type];
    unset($_SESSION[$type]);
    $cls = $type === 'success' ? 'alert-success' : 'alert-danger';
    return "<div class='alert {$cls} alert-dismissible fade show' role='alert'>
                {$msg}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

function formatRupiah(float $nominal): string {
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

function namaBulan(int $bulan): string {
    $list = ['','Januari','Februari','Maret','April','Mei','Juni',
             'Juli','Agustus','September','Oktober','November','Desember'];
    return $list[$bulan] ?? '-';
}
