<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Kelas.php';

$model = new Kelas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create')      { $model->create($_POST); $_SESSION['success'] = 'Kelas ditambahkan'; }
        elseif ($action === 'update')  { $model->update((int)$_POST['id'], $_POST); $_SESSION['success'] = 'Kelas diperbarui'; }
        elseif ($action === 'delete')  { $model->delete((int)$_POST['id']); $_SESSION['success'] = 'Kelas dihapus'; }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal: masih ada data terkait';
    }
    header('Location: ' . BASE_URL . 'views/admin/kelas/index.php');
    exit;
}

$data = $model->findAll();
require_once __DIR__ . '/../../../views/layout/header.php';
require_once __DIR__ . '/../../../views/layout/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-building me-2"></i>Data Kelas</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
      <i class="bi bi-plus-lg me-1"></i>Tambah Kelas
    </button>
  </div>
  <?= flash('success') ?><?= flash('error') ?>
  <div class="card">
    <div class="card-body">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr><th>#</th><th>Nama Kelas</th><th>Tingkat</th><th>Jurusan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach ($data as $i => $k): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($k['nama_kelas']) ?></td>
            <td><span class="badge bg-info text-dark"><?= $k['tingkat'] ?></span></td>
            <td><?= htmlspecialchars($k['jurusan']) ?></td>
            <td>
              <button class="btn btn-sm btn-warning" onclick="editKelas(<?= htmlspecialchars(json_encode($k)) ?>)"><i class="bi bi-pencil"></i></button>
              <form method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $k['id_kelas'] ?>">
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
          <h5 class="modal-title" id="modalTitle">Tambah Kelas</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kelas</label>
            <input type="text" name="nama_kelas" id="fNama" class="form-control" placeholder="X RPL 1" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Tingkat</label>
            <select name="tingkat" id="fTingkat" class="form-select" required>
              <option value="X">X</option>
              <option value="XI">XI</option>
              <option value="XII">XII</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Jurusan</label>
            <input type="text" name="jurusan" id="fJurusan" class="form-control" required>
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
  document.getElementById('modalTitle').textContent = 'Tambah Kelas';
  ['fNama','fJurusan'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('fTingkat').value = 'X';
}
function editKelas(k) {
  document.getElementById('formAction').value = 'update';
  document.getElementById('formId').value = k.id_kelas;
  document.getElementById('modalTitle').textContent = 'Edit Kelas';
  document.getElementById('fNama').value = k.nama_kelas;
  document.getElementById('fTingkat').value = k.tingkat;
  document.getElementById('fJurusan').value = k.jurusan;
  new bootstrap.Modal(document.getElementById('modalForm')).show();
}
</script>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
