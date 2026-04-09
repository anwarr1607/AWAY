<?php
require_once __DIR__ . '/../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Petugas.php';
require_once __DIR__ . '/../../models/Kelas.php';
require_once __DIR__ . '/../../models/Spp.php';

$totalPetugas = count((new Petugas())->findAll());
$totalKelas   = count((new Kelas())->findAll());
$totalSpp     = count((new Spp())->findAll());

require_once __DIR__ . '/../../views/layout/header.php';
require_once __DIR__ . '/../../views/layout/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold">Dashboard Admin</h5>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y') ?></span>
  </div>

  <div class="row g-3">
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#34a853,#1e7e34);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Total Petugas</div><div class="fs-2 fw-bold"><?= $totalPetugas ?></div></div>
          <i class="bi bi-person-badge fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#1a73e8,#1557b0);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Total Kelas</div><div class="fs-2 fw-bold"><?= $totalKelas ?></div></div>
          <i class="bi bi-building fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#fbbc04,#f09300);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Total Data SPP</div><div class="fs-2 fw-bold"><?= $totalSpp ?></div></div>
          <i class="bi bi-cash-stack fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../views/layout/footer.php'; ?>
