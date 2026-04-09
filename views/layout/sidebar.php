<?php
$role = $_SESSION['role'] ?? '';
$menus = [];

if ($role === 'admin') {
    $menus = [
        ['icon'=>'bi-speedometer2','label'=>'Dashboard','url'=>'views/admin/dashboard.php'],
        ['icon'=>'bi-person-badge','label'=>'Data Petugas','url'=>'views/admin/petugas/index.php'],
        ['icon'=>'bi-building','label'=>'Data Kelas','url'=>'views/admin/kelas/index.php'],
        ['icon'=>'bi-cash-stack','label'=>'Data SPP','url'=>'views/admin/spp/index.php'],
    ];
} elseif ($role === 'petugas') {
    $menus = [
        ['icon'=>'bi-speedometer2','label'=>'Dashboard','url'=>'views/petugas/dashboard.php'],
        ['icon'=>'bi-receipt','label'=>'Entri Pembayaran','url'=>'views/petugas/pembayaran/form.php'],
        ['icon'=>'bi-clock-history','label'=>'History Pembayaran','url'=>'views/petugas/pembayaran/index.php'],
    ];
} elseif ($role === 'siswa') {
    $menus = [
        ['icon'=>'bi-speedometer2','label'=>'Dashboard','url'=>'views/siswa/dashboard.php'],
        ['icon'=>'bi-clock-history','label'=>'History Pembayaran','url'=>'views/siswa/history.php'],
    ];
}

$currentFile = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar d-flex flex-column">
  <div class="brand">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-mortarboard-fill fs-4 text-white"></i>
      <div>
        <h5><?= APP_NAME ?></h5>
        <small class="text-white-50">SMK Bakti Nusantara 666</small>
      </div>
    </div>
  </div>
  <nav class="nav flex-column mt-2 flex-grow-1">
    <?php foreach ($menus as $m): ?>
    <a href="<?= BASE_URL . $m['url'] ?>" class="nav-link <?= basename($m['url']) === $currentFile ? 'active' : '' ?>">
      <i class="bi <?= $m['icon'] ?> me-2"></i><?= $m['label'] ?>
    </a>
    <?php endforeach; ?>
  </nav>
  <div class="p-3 border-top border-white border-opacity-25">
    <div class="d-flex align-items-center gap-2 mb-2">
      <i class="bi bi-person-circle text-white fs-5"></i>
      <div>
        <div class="text-white small fw-semibold"><?= htmlspecialchars($_SESSION['user']['nama']) ?></div>
        <div class="text-white-50" style="font-size:.75rem"><?= strtoupper($role) ?></div>
      </div>
    </div>
    <a href="<?= BASE_URL ?>logout.php" class="btn btn-sm btn-outline-light w-100">
      <i class="bi bi-box-arrow-left me-1"></i>Logout
    </a>
  </div>
</div>
