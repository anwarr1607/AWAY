<?php
require_once __DIR__ . '/../../config/helpers.php';
requireLogin('petugas','admin');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Pembayaran.php';
require_once __DIR__ . '/../../models/Siswa.php';

$pembayaran = new Pembayaran();
$siswa      = new Siswa();
$bulanIni   = (int)date('m');
$tahunIni   = (int)date('Y');
$laporanBulan = $pembayaran->getLaporan($bulanIni, $tahunIni, null);
$totalBulanIni = array_sum(array_column($laporanBulan, 'nominal'));
$totalSiswa    = count($siswa->findAll());

require_once __DIR__ . '/../../views/layout/header.php';
require_once __DIR__ . '/../../views/layout/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold">Dashboard Petugas</h5>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y') ?></span>
  </div>
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#1a73e8,#1557b0);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Total Siswa</div><div class="fs-2 fw-bold"><?= $totalSiswa ?></div></div>
          <i class="bi bi-people fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#34a853,#1e7e34);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Transaksi Bulan Ini</div><div class="fs-2 fw-bold"><?= count($laporanBulan) ?></div></div>
          <i class="bi bi-receipt fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card" style="background:linear-gradient(135deg,#fbbc04,#f09300);">
        <div class="d-flex justify-content-between align-items-center">
          <div><div class="small opacity-75">Pemasukan Bulan Ini</div><div class="fs-5 fw-bold"><?= formatRupiah($totalBulanIni) ?></div></div>
          <i class="bi bi-cash-stack fs-1 opacity-50"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header bg-primary text-white fw-semibold">Transaksi Terbaru</div>
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Bulan</th><th>Nominal</th></tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($laporanBulan, 0, 10) as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['tanggal_bayar'])) ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($r['nama_siswa']) ?></td>
            <td><?= htmlspecialchars($r['nama_kelas']) ?></td>
            <td><?= namaBulan($r['bulan']) ?></td>
            <td class="text-success"><?= formatRupiah($r['nominal']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../views/layout/footer.php'; ?>
