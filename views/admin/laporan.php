<?php
require_once __DIR__ . '/../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Pembayaran.php';
require_once __DIR__ . '/../../models/Kelas.php';

$bulan    = !empty($_GET['bulan'])    ? (int)$_GET['bulan']    : null;
$tahun    = !empty($_GET['tahun'])    ? (int)$_GET['tahun']    : (int)date('Y');
$id_kelas = !empty($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : null;

$data         = (new Pembayaran())->getLaporan($bulan, $tahun, $id_kelas);
$kelasList    = (new Kelas())->findAll();
$totalNominal = array_sum(array_column($data, 'nominal'));
$bulanList    = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                 7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
?>
<?php require_once __DIR__ . '/../../views/layout/header.php'; ?>
<?php require_once __DIR__ . '/../../views/layout/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2"></i>Laporan Pembayaran SPP</h5>
    <button class="btn btn-success btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
  </div>

  <!-- Filter -->
  <div class="card mb-3">
    <div class="card-body py-2">
      <form class="row g-2 align-items-end" method="GET">
        <div class="col-auto">
          <label class="form-label small fw-semibold mb-1">Bulan</label>
          <select name="bulan" class="form-select form-select-sm">
            <option value="">Semua Bulan</option>
            <?php foreach ($bulanList as $b => $n): ?>
            <option value="<?= $b ?>" <?= (isset($_GET['bulan']) && $_GET['bulan'] == $b) ? 'selected' : '' ?>><?= $n ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-auto">
          <label class="form-label small fw-semibold mb-1">Tahun</label>
          <input type="number" name="tahun" class="form-control form-control-sm" value="<?= htmlspecialchars($_GET['tahun'] ?? date('Y')) ?>" style="width:90px">
        </div>
        <div class="col-auto">
          <label class="form-label small fw-semibold mb-1">Kelas</label>
          <select name="id_kelas" class="form-select form-select-sm">
            <option value="">Semua Kelas</option>
            <?php foreach ($kelasList as $k): ?>
            <option value="<?= $k['id_kelas'] ?>" <?= (isset($_GET['id_kelas']) && $_GET['id_kelas'] == $k['id_kelas']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($k['nama_kelas']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-auto">
          <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
      <span>Hasil Laporan</span>
      <span class="fw-bold"><?= count($data) ?> transaksi | Total: <?= formatRupiah($totalNominal) ?></span>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr><th>#</th><th>Tanggal</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Bulan/Tahun</th><th>Nominal</th><th>Petugas</th></tr>
          </thead>
          <tbody>
            <?php if (empty($data)): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data</td></tr>
            <?php else: foreach ($data as $i => $r): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= date('d/m/Y', strtotime($r['tanggal_bayar'])) ?></td>
              <td><?= htmlspecialchars($r['nis']) ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($r['nama_siswa']) ?></td>
              <td><?= htmlspecialchars($r['nama_kelas']) ?></td>
              <td><?= namaBulan($r['bulan']) . ' ' . $r['tahun'] ?></td>
              <td class="text-success fw-semibold"><?= formatRupiah($r['nominal']) ?></td>
              <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
          <?php if (!empty($data)): ?>
          <tfoot class="table-light fw-bold">
            <tr><td colspan="6" class="text-end">Total:</td><td class="text-success"><?= formatRupiah($totalNominal) ?></td><td></td></tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>
  </div>
</div>
<style>@media print { .sidebar,.topbar button,.card-header button { display:none; } .main-content { margin-left:0; } }</style>
<?php require_once __DIR__ . '/../../views/layout/footer.php'; ?>
