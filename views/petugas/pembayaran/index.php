<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('petugas','admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Pembayaran.php';

$data = (new Pembayaran())->findAll();
?>
<?php require_once __DIR__ . '/../../../views/layout/header.php'; ?>
<?php require_once __DIR__ . '/../../../views/layout/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>History Pembayaran</h5>
    <a href="<?= BASE_URL ?>views/petugas/pembayaran/form.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Entri Pembayaran
    </a>
  </div>
  <?= flash('success') ?><?= flash('error') ?>
  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr><th>#</th><th>Tanggal</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Bulan/Tahun</th><th>Nominal</th><th>Petugas</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php if (empty($data)): ?>
            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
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
              <td>
                <a href="<?= BASE_URL ?>views/shared/history.php?id=<?= $r['id_siswa'] ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
              </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
