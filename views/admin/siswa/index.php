<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Siswa.php';

$siswaModel = new Siswa();
$keyword    = $_GET['q'] ?? '';
$data       = $keyword ? $siswaModel->search($keyword) : $siswaModel->findAll();
?>
<?php require_once __DIR__ . '/../../../views/layout/header.php'; ?>
<?php require_once __DIR__ . '/../../../views/layout/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><i class="bi bi-people me-2"></i>Data Siswa</h5>
    <a href="<?= BASE_URL ?>views/admin/siswa/form.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Tambah Siswa
    </a>
  </div>
  <?= flash('success') ?><?= flash('error') ?>
  <div class="card">
    <div class="card-body">
      <form class="d-flex gap-2 mb-3" method="GET">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / NIS..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-search"></i></button>
      </form>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr><th>#</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Username</th><th>No. HP</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php if (empty($data)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr>
            <?php else: foreach ($data as $i => $s): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><span class="badge bg-secondary"><?= htmlspecialchars($s['nis']) ?></span></td>
              <td class="fw-semibold"><?= htmlspecialchars($s['nama']) ?></td>
              <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
              <td><?= htmlspecialchars($s['username']) ?></td>
              <td><?= htmlspecialchars($s['no_hp'] ?: '-') ?></td>
              <td>
                <a href="<?= BASE_URL ?>views/admin/siswa/form.php?id=<?= $s['id_siswa'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <a href="<?= BASE_URL ?>views/admin/siswa/history.php?id=<?= $s['id_siswa'] ?>" class="btn btn-sm btn-info"><i class="bi bi-clock-history"></i></a>
                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $s['id_siswa'] ?>, '<?= htmlspecialchars($s['nama']) ?>')"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<form id="deleteForm" method="POST" action="<?= BASE_URL ?>views/admin/siswa/delete.php">
  <input type="hidden" name="id" id="deleteId">
</form>
<script>
function confirmDelete(id, nama) {
  if (confirm('Hapus siswa "' + nama + '"?')) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteForm').submit();
  }
}
</script>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
