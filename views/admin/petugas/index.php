<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Petugas.php';

$model = new Petugas();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            $model->create($_POST);
            $_SESSION['success'] = 'Petugas berhasil ditambahkan';
        } elseif ($action === 'update') {
            $model->update((int)$_POST['id'], $_POST);
            $_SESSION['success'] = 'Petugas berhasil diperbarui';
        } elseif ($action === 'delete') {
            $model->delete((int)$_POST['id']);
            $_SESSION['success'] = 'Petugas berhasil dihapus';
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal: ' . ($e->getCode() == 23000 ? 'Username sudah digunakan' : $e->getMessage());
    }
    header('Location: ' . BASE_URL . 'views/admin/petugas/index.php');
    exit;
}

$data   = $model->findAll();
$edit   = isset($_GET['id']) ? $model->findById((int)$_GET['id']) : null;

require_once __DIR__ . '/../../../views/layout/header.php';
require_once __DIR__ . '/../../../views/layout/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2"></i>Data Petugas</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
      <i class="bi bi-plus-lg me-1"></i>Tambah Petugas
    </button>
  </div>
  <?= flash('success') ?><?= flash('error') ?>
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr><th>#</th><th>Nama</th><th>Username</th><th>Role</th><th>No. HP</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($data as $i => $p): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
              <td><?= htmlspecialchars($p['username']) ?></td>
              <td><span class="badge <?= $p['role']==='admin' ? 'bg-danger' : 'bg-primary' ?>"><?= strtoupper($p['role']) ?></span></td>
              <td><?= htmlspecialchars($p['no_hp'] ?: '-') ?></td>
              <td><span class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
              <td>
                <button class="btn btn-sm btn-warning" onclick="editPetugas(<?= htmlspecialchars(json_encode($p)) ?>)"><i class="bi bi-pencil"></i></button>
                <?php if ($p['id_petugas'] != $_SESSION['id_user']): ?>
                <form method="POST" class="d-inline" onsubmit="return confirm('Hapus petugas ini?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $p['id_petugas'] ?>">
                  <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="action" id="formAction" value="create">
        <input type="hidden" name="id" id="formId">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Tambah Petugas</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" name="nama" id="fNama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Username</label>
            <input type="text" name="username" id="fUsername" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Password <small class="text-muted" id="pwdNote"></small></label>
            <input type="password" name="password" id="fPassword" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Role</label>
            <select name="role" id="fRole" class="form-select">
              <option value="petugas">Petugas</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">No. HP</label>
            <input type="text" name="no_hp" id="fNoHp" class="form-control">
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
  document.getElementById('modalTitle').textContent = 'Tambah Petugas';
  document.getElementById('fNama').value = '';
  document.getElementById('fUsername').value = '';
  document.getElementById('fPassword').required = true;
  document.getElementById('pwdNote').textContent = '';
  document.getElementById('fRole').value = 'petugas';
  document.getElementById('fNoHp').value = '';
}
function editPetugas(p) {
  document.getElementById('formAction').value = 'update';
  document.getElementById('formId').value = p.id_petugas;
  document.getElementById('modalTitle').textContent = 'Edit Petugas';
  document.getElementById('fNama').value = p.nama;
  document.getElementById('fUsername').value = p.username;
  document.getElementById('fPassword').required = false;
  document.getElementById('pwdNote').textContent = '(kosongkan jika tidak diubah)';
  document.getElementById('fRole').value = p.role;
  document.getElementById('fNoHp').value = p.no_hp || '';
  new bootstrap.Modal(document.getElementById('modalForm')).show();
}
</script>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
