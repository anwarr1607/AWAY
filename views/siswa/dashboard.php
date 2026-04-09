<?php
require_once __DIR__ . '/../../config/helpers.php';
requireLogin('siswa');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Pembayaran.php';

$id_siswa = $_SESSION['id_user'];
$pembayaran = new Pembayaran();
$bulanIni   = (int)date('m');
$tahunIni   = (int)date('Y');
$history    = $pembayaran->findBySiswa($id_siswa);
$totalBayar = array_sum(array_column($history, 'nominal'));
$lunasBulan = array_column(array_filter($history, fn($r) => $r['tahun'] == $tahunIni), 'bulan');

require_once __DIR__ . '/../../views/layout/header.php';
require_once __DIR__ . '/../../views/layout/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold">Dashboard Siswa</h5>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y') ?></span>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#1a73e8,#1557b0);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Total Dibayar</div><div class="fs-5 fw-bold"><?= formatRupiah($totalBayar) ?></div></div>
          <i class="bi bi-cash-stack fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#34a853,#1e7e34);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Bulan Lunas <?= $tahunIni ?></div><div class="fs-2 fw-bold"><?= count($lunasBulan) ?>/12</div></div>
          <i class="bi bi-check-circle fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card" style="background:<?= in_array($bulanIni, $lunasBulan) ? 'linear-gradient(135deg,#34a853,#1e7e34)' : 'linear-gradient(135deg,#ea4335,#c62828)' ?>;">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Bulan Ini</div><div class="fs-5 fw-bold"><?= in_array($bulanIni, $lunasBulan) ? 'LUNAS' : 'BELUM BAYAR' ?></div></div>
          <i class="bi bi-<?= in_array($bulanIni, $lunasBulan) ? 'check-circle' : 'exclamation-circle' ?> fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Status grid -->
  <div class="card mb-3">
    <div class="card-header bg-light fw-semibold">Status Pembayaran <?= $tahunIni ?></div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2">
        <?php
        $bulanNames = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        for ($b = 1; $b <= 12; $b++):
          $lunas = in_array($b, $lunasBulan);
        ?>
        <span class="badge px-3 py-2 <?= $lunas ? 'bg-success' : 'bg-danger' ?>" style="font-size:.85rem;">
          <?= $bulanNames[$b] ?> <?= $lunas ? '✓' : '✗' ?>
        </span>
        <?php endfor; ?>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header bg-primary text-white fw-semibold">Riwayat Pembayaran</div>
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Bulan/Tahun</th><th>Nominal</th><th>Tanggal Bayar</th><th>Petugas</th></tr>
        </thead>
        <tbody>
          <?php if (empty($history)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pembayaran</td></tr>
          <?php else: foreach ($history as $i => $r): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td class="fw-semibold"><?= namaBulan($r['bulan']) . ' ' . $r['tahun'] ?></td>
            <td class="text-success fw-semibold"><?= formatRupiah($r['nominal']) ?></td>
            <td><?= date('d/m/Y', strtotime($r['tanggal_bayar'])) ?></td>
            <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../views/layout/footer.php'; ?>
