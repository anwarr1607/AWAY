<?php
require_once __DIR__ . '/../../config/helpers.php';
requireLogin('admin','petugas','siswa');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Pembayaran.php';
require_once __DIR__ . '/../../models/Siswa.php';

$id_siswa  = $_SESSION['role'] === 'siswa' ? $_SESSION['id_user'] : (int)($_GET['id'] ?? 0);
$siswaData = (new Siswa())->findById($id_siswa);
$history   = (new Pembayaran())->findBySiswa($id_siswa);
?>
<?php require_once __DIR__ . '/../../views/layout/header.php'; ?>
<?php require_once __DIR__ . '/../../views/layout/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>History Pembayaran</h5>
    <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
  </div>

  <?php if ($siswaData): ?>
  <div class="card mb-3">
    <div class="card-body py-2">
      <div class="row">
        <div class="col-md-3"><small class="text-muted">NIS</small><div class="fw-semibold"><?= htmlspecialchars($siswaData['nis']) ?></div></div>
        <div class="col-md-4"><small class="text-muted">Nama</small><div class="fw-semibold"><?= htmlspecialchars($siswaData['nama']) ?></div></div>
        <div class="col-md-3"><small class="text-muted">Kelas</small><div class="fw-semibold"><?= htmlspecialchars($siswaData['nama_kelas']) ?></div></div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Status per bulan tahun ini -->
  <div class="card mb-3">
    <div class="card-header bg-light fw-semibold">Status Pembayaran <?= date('Y') ?></div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2">
        <?php
        $bulanNames = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $lunasBulan = array_column($history, 'bulan');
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
    <div class="card-header bg-primary text-white fw-semibold">Riwayat Transaksi</div>
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Bulan/Tahun</th><th>Nominal</th><th>Tanggal Bayar</th><th>Tahun Ajaran</th><th>Petugas</th></tr>
        </thead>
        <tbody>
          <?php if (empty($history)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pembayaran</td></tr>
          <?php else: foreach ($history as $i => $r): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td class="fw-semibold"><?= namaBulan($r['bulan']) . ' ' . $r['tahun'] ?></td>
            <td class="text-success fw-semibold"><?= formatRupiah($r['nominal']) ?></td>
            <td><?= date('d/m/Y', strtotime($r['tanggal_bayar'])) ?></td>
            <td><?= htmlspecialchars($r['tahun_ajaran']) ?></td>
            <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../views/layout/footer.php'; ?>
