<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../models/Siswa.php';
require_once __DIR__ . '/../../../models/Kelas.php';

$id        = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kelasModel = new Kelas();
$siswaModel = new Siswa();
$kelasList  = $kelasModel->findAll();
$siswa      = $id ? $siswaModel->findById($id) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($id) {
            $siswaModel->update($id, $_POST);
            $_SESSION['success'] = 'Data siswa berhasil diperbarui';
        } else {
            $siswaModel->create($_POST);
            $_SESSION['success'] = 'Data siswa berhasil ditambahkan';
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal: ' . ($e->getCode() == 23000 ? 'NIS atau username sudah digunakan' : $e->getMessage());
    }
    header('Location: ' . BASE_URL . 'views/admin/siswa/index.php');
    exit;
}
?>
<?php require_once __DIR__ . '/../../../views/layout/header.php'; ?>
<?php require_once __DIR__ . '/../../../views/layout/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-bold"><?= $id ? 'Edit' : 'Tambah' ?> Siswa</h5>
    <a href="<?= BASE_URL ?>views/admin/siswa/index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
  </div>
  <?= flash('error') ?>
  <div class="card" style="max-width:600px;">
    <div class="card-body p-4">
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">NIS</label>
            <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($siswa['nis'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($siswa['nama'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Kelas</label>
            <select name="id_kelas" class="form-select" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($kelasList as $k): ?>
              <option value="<?= $k['id_kelas'] ?>" <?= ($siswa['id_kelas'] ?? '') == $k['id_kelas'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['nama_kelas']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">No. HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($siswa['no_hp'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($siswa['username'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Password <?= $id ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '' ?></label>
            <input type="password" name="password" class="form-control" <?= $id ? '' : 'required' ?>>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($siswa['alamat'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../../views/layout/footer.php'; ?>
