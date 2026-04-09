<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Spp.php';
require_once __DIR__ . '/../../../models/Kelas.php';

$model = new Spp();
$kelas = new Kelas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create')     { $model->create($_POST); $_SESSION['success'] = 'Data SPP ditambahkan'; }
        elseif ($action === 'update') { $model->update((int)$_POST['id'], $_POST); $_SESSION['success'] = 'Data SPP diperbarui'; }
        elseif ($action === 'delete') { $model->delete((int)$_POST['id']); $_SESSION['success'] = 'Data SPP dihapus'; }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menyimpan data';
    }
    header('Location: ' . BASE_URL . 'views/admin/spp/index.php');
    exit;
}

$data      = $model->findAll();
$kelasList = $kelas->findAll();
require_once __DIR__ . '/../../../views/layout/header.php';
require_once __DIR__ . '/../../../views/layout/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-cash-stack me-2"></i>Data SPP</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
      <i class="bi bi-plus-lg me-1"></i>Tambah SPP
    </button>
  </div>
  <?= flash('success') ?><?= flash('error') ?>
  <div class="card">
    <div class="card-body">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr><th>#</th><th>Tahun Ajaran</th><th>Kelas</th><th>Nominal</th><th>Nama</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach ($data as $i => $s): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><span class="badge bg-primary"><?= htmlspecialchars($s['tahun_ajaran']) ?></span></td>
            <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
            <td class="fw-semibold text-success"><?= formatRupiah($s['nominal']) ?></td>
            <td><?= htmlspecialchars($s['keterangan'] ?: '-') ?></td>
            <td>
              <button class="btn btn-sm btn-warning" onclick="editSpp(<?= htmlspecialchars(json_encode($s)) ?>)"><i class="bi bi-pencil"></i></button>
              <form method="POST" class="d-inline" onsubmit="return confirm('Hapus data SPP ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $s['id_spp'] ?>">
                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="action" id="formAction" value="create">
        <input type="hidden" name="id" id="formId">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Tambah Data SPP</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" id="fTahun" class="form-control" placeholder="2022/2023" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kelas</label>
            <select name="id_kelas" id="fKelas" class="form-select" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($kelasList as $k): ?>
              <option value="<?= $k['id_kelas'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Nominal (Rp)</label>
            <input type="number" name="nominal" id="fNominal" class="form-control" min="0" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" name="keterangan" id="fKet" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
function resetForm() {
  document.getElementById('formAction').value = 'create';
  document.getElementById('formId').value = '';
  document.getElementById('modalTitle').textContent = 'Tambah Data SPP';
  ['fTahun','fNominal','fKet'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('fKelas').value = '';
}
function editSpp(s) {
  document.getElementById('formAction').value = 'update';
  document.getElementById('formId').value = s.id_spp;
  document.getElementById('modalTitle').textContent = 'Edit Data SPP';
  document.getElementById('fTahun').value = s.tahun_ajaran;
  document.getElementById('fKelas').value = s.id_kelas;
  document.getElementById('fNominal').value = s.nominal;
  document.getElementById('fKet').value = s.keterangan || '';
  new bootstrap.Modal(document.getElementById('modalForm')).show();
}
</script>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
