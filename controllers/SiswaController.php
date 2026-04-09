<?php
require_once __DIR__ . '/../models/Siswa.php';
require_once __DIR__ . '/../models/Kelas.php';

class SiswaController {
    private Siswa $siswa;
    private Kelas $kelas;

    public function __construct() {
        $this->siswa = new Siswa();
        $this->kelas = new Kelas();
    }

    public function index(): void {
        $keyword = $_GET['q'] ?? '';
        $data = $keyword ? $this->siswa->search($keyword) : $this->siswa->findAll();
        require_once __DIR__ . '/../views/admin/siswa/index.php';
    }

    public function create(): void {
        $kelasList = $this->kelas->findAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->siswa->create($_POST);
                $_SESSION['success'] = 'Data siswa berhasil ditambahkan';
            } catch (PDOException $e) {
                $_SESSION['error'] = 'Gagal: ' . ($e->getCode() == 23000 ? 'NIS atau username sudah digunakan' : $e->getMessage());
            }
            header('Location: ' . BASE_URL . 'views/admin/siswa/index.php');
            exit;
        }
        require_once __DIR__ . '/../views/admin/siswa/form.php';
    }

    public function edit(int $id): void {
        $siswa    = $this->siswa->findById($id);
        $kelasList = $this->kelas->findAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->siswa->update($id, $_POST);
                $_SESSION['success'] = 'Data siswa berhasil diperbarui';
            } catch (PDOException $e) {
                $_SESSION['error'] = 'Gagal memperbarui data';
            }
            header('Location: ' . BASE_URL . 'views/admin/siswa/index.php');
            exit;
        }
        require_once __DIR__ . '/../views/admin/siswa/form.php';
    }

    public function delete(int $id): void {
        try {
            $this->siswa->delete($id);
            $_SESSION['success'] = 'Data siswa berhasil dihapus';
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Gagal menghapus: data terkait pembayaran masih ada';
        }
        header('Location: ' . BASE_URL . 'views/admin/siswa/index.php');
        exit;
    }
}
