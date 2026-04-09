<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('petugas','admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Siswa.php';
require_once __DIR__ . '/../../../models/Spp.php';
require_once __DIR__ . '/../../../models/Pembayaran.php';

$siswaList = (new Siswa())->findAll();
$sppList   = (new Spp())->findAll();
$bulanList = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
              7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_siswa'     => (int)$_POST['id_siswa'],
        'id_petugas'   => $_SESSION['id_user'],
        'id_spp'       => (int)$_POST['id_spp'],
        'bulan'        => (int)$_POST['bulan'],
        'tahun'        => (int)$_POST['tahun'],
        'nominal'      => (float)$_POST['nominal'],
        'tanggal_bayar'=> $_POST['tanggal_bayar'],
        'keterangan'   => $_POST['keterangan'] ?? '',
    ];
    $result = (new Pembayaran())->bayar($data);
    if ($result['status'] === 'SUCCESS') {
        $_SESSION['success'] = 'Pembayaran berhasil dicatat';
    } else {
        $_SESSION['error'] = $result['status'];
    }
    header('Location: ' . BASE_URL . 'views/petugas/pembayaran/index.php');
    exit;
}
?>
<?php require_once __DIR__ . '/../../../views/layout/header.php'; ?>
<?php require_once __DIR__ . '/../../../views/layout/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>Entri Pembayaran SPP</h5>
    <a href="<?= BASE_URL ?>views/petugas/pembayaran/index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list me-1"></i>Daftar Pembayaran</a>
  </div>
  <?= flash('success') ?><?= flash('error') ?>
  <div class="card" style="max-width:600px;">
    <div class="card-body p-4">
      <form method="POST" id="formBayar">
        <div class="mb-3">
          <label class="form-label fw-semibold">Siswa</label>
          <select name="id_siswa" id="id_siswa" class="form-select" required onchange="loadSpp()">
            <option value="">-- Pilih Siswa --</option>
            <?php foreach ($siswaList as $s): ?>
            <option value="<?= $s['id_siswa'] ?>" data-kelas="<?= $s['id_kelas'] ?>">
              <?= htmlspecialchars($s['nis'] . ' - ' . $s['nama'] . ' (' . $s['nama_kelas'] . ')') ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Bulan</label>
            <select name="bulan" class="form-select" required>
              <?php foreach ($bulanList as $b => $n): ?>
              <option value="<?= $b ?>" <?= $b == date('n') ? 'selected' : '' ?>><?= $n ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Tahun</label>
            <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>" required>
          </div>
        </div>
        <div class="mb-3 mt-3">
          <label class="form-label fw-semibold">Tarif SPP</label>
          <select name="id_spp" id="id_spp" class="form-select" required onchange="setNominal()">
            <option value="">-- Pilih Tarif --</option>
            <?php foreach ($sppList as $s): ?>
            <option value="<?= $s['id_spp'] ?>" data-nominal="<?= $s['nominal'] ?>" data-kelas="<?= $s['id_kelas'] ?>">
              <?= htmlspecialchars($s['nama_kelas'] . ' - ' . $s['tahun_ajaran'] . ' (' . formatRupiah($s['nominal']) . ')') ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Nominal (Rp)</label>
          <input type="number" name="nominal" id="nominal" class="form-control" min="0" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Tanggal Bayar</label>
          <input type="date" name="tanggal_bayar" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Keterangan</label>
          <input type="text" name="keterangan" class="form-control" placeholder="Opsional">
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
          <i class="bi bi-save me-2"></i>Simpan Pembayaran
        </button>
      </form>
    </div>
  </div>
</div>
<script>
function setNominal() {
  const sel = document.getElementById('id_spp');
  const opt = sel.options[sel.selectedIndex];
  document.getElementById('nominal').value = opt.dataset.nominal || '';
}
function loadSpp() {
  const siswaOpt = document.getElementById('id_siswa').options[document.getElementById('id_siswa').selectedIndex];
  const kelasId  = siswaOpt.dataset.kelas;
  const sppSel   = document.getElementById('id_spp');
  Array.from(sppSel.options).forEach(o => {
    o.style.display = (!o.value || o.dataset.kelas === kelasId) ? '' : 'none';
  });
  sppSel.value = '';
  document.getElementById('nominal').value = '';
}
</script>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
