<?php
require_once __DIR__ . '/../models/Pembayaran.php';
require_once __DIR__ . '/../models/Siswa.php';
require_once __DIR__ . '/../models/Spp.php';
require_once __DIR__ . '/../models/Kelas.php';

class PembayaranController {
    private Pembayaran $pembayaran;
    private Siswa $siswa;
    private Spp $spp;
    private Kelas $kelas;

    public function __construct() {
        $this->pembayaran = new Pembayaran();
        $this->siswa      = new Siswa();
        $this->spp        = new Spp();
        $this->kelas      = new Kelas();
    }

    public function index(): void {
        $data = $this->pembayaran->findAll();
        require_once __DIR__ . '/../views/petugas/pembayaran/index.php';
    }

    public function create(): void {
        $siswaList = $this->siswa->findAll();
        $sppList   = $this->spp->findAll();
        $bulanList = $this->getBulanList();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id_siswa'    => (int)$_POST['id_siswa'],
                'id_petugas'  => $_SESSION['id_user'],
                'id_spp'      => (int)$_POST['id_spp'],
                'bulan'       => (int)$_POST['bulan'],
                'tahun'       => (int)$_POST['tahun'],
                'nominal'     => (float)$_POST['nominal'],
                'tanggal_bayar' => $_POST['tanggal_bayar'],
                'keterangan'  => $_POST['keterangan'] ?? '',
            ];

            $result = $this->pembayaran->bayar($data);

            if ($result['status'] === 'SUCCESS') {
                $_SESSION['success'] = 'Pembayaran berhasil dicatat';
            } else {
                $_SESSION['error'] = $result['status'];
            }
            header('Location: ' . BASE_URL . 'views/petugas/pembayaran/index.php');
            exit;
        }
        require_once __DIR__ . '/../views/petugas/pembayaran/form.php';
    }

    public function history(int $id_siswa = 0): void {
        $role = $_SESSION['role'];
        if ($role === 'siswa') {
            $id_siswa = $_SESSION['id_user'];
        }
        $siswaData = $this->siswa->findById($id_siswa);
        $history   = $this->pembayaran->findBySiswa($id_siswa);
        require_once __DIR__ . '/../views/shared/history.php';
    }

    public function laporan(): void {
        $bulan    = !empty($_GET['bulan']) ? (int)$_GET['bulan'] : null;
        $tahun    = !empty($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
        $id_kelas = !empty($_GET['id_kelas']) ? (int)$_GET['id_kelas'] : null;

        $data      = $this->pembayaran->getLaporan($bulan, $tahun, $id_kelas);
        $kelasList = $this->kelas->findAll();
        $bulanList = $this->getBulanList();
        $totalNominal = array_sum(array_column($data, 'nominal'));

        require_once __DIR__ . '/../views/admin/laporan.php';
    }

    private function getBulanList(): array {
        return [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
    }
}
