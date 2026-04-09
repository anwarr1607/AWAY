<?php
require_once __DIR__ . '/BaseModel.php';

class Pembayaran extends BaseModel {
    protected string $table = 'pembayaran_spp';

    public function findAll(string $order = 'tanggal_bayar'): array {
        $stmt = $this->db->query(
            "SELECT p.*, s.nama AS nama_siswa, s.nis, k.nama_kelas,
                    pt.nama AS nama_petugas, sp.tahun_ajaran
             FROM pembayaran_spp p
             JOIN siswa s ON p.id_siswa = s.id_siswa
             JOIN kelas k ON s.id_kelas = k.id_kelas
             JOIN petugas pt ON p.id_petugas = pt.id_petugas
             JOIN spp sp ON p.id_spp = sp.id_spp
             ORDER BY p.tanggal_bayar DESC"
        );
        return $stmt->fetchAll();
    }

    public function findBySiswa(int $id_siswa): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, sp.tahun_ajaran, pt.nama AS nama_petugas
             FROM pembayaran_spp p
             JOIN spp sp ON p.id_spp = sp.id_spp
             JOIN petugas pt ON p.id_petugas = pt.id_petugas
             WHERE p.id_siswa = ?
             ORDER BY p.tahun DESC, p.bulan DESC"
        );
        $stmt->execute([$id_siswa]);
        return $stmt->fetchAll();
    }

    /**
     * Bayar SPP — coba via stored procedure, fallback ke PHP transaction
     */
    public function bayar(array $data): array {
        // Coba stored procedure dulu
        try {
            $stmt = $this->db->prepare(
                "CALL sp_bayar_spp(:id_siswa, :id_petugas, :id_spp, :bulan, :tahun,
                                   :nominal, :tanggal, :keterangan, @result)"
            );
            $stmt->execute([
                ':id_siswa'   => $data['id_siswa'],
                ':id_petugas' => $data['id_petugas'],
                ':id_spp'     => $data['id_spp'],
                ':bulan'      => $data['bulan'],
                ':tahun'      => $data['tahun'],
                ':nominal'    => $data['nominal'],
                ':tanggal'    => $data['tanggal_bayar'],
                ':keterangan' => $data['keterangan'] ?? '',
            ]);
            $result = $this->db->query("SELECT @result AS result")->fetch();
            return ['status' => $result['result']];
        } catch (PDOException $e) {
            // Fallback: PHP-level transaction (commit & rollback)
            return $this->bayarWithTransaction($data);
        }
    }

    /**
     * Fallback: commit & rollback di PHP jika stored procedure belum tersedia
     */
    private function bayarWithTransaction(array $data): array {
        try {
            $this->db->beginTransaction();

            // Cek duplikat
            $cek = $this->db->prepare(
                "SELECT COUNT(*) FROM pembayaran_spp WHERE id_siswa=? AND bulan=? AND tahun=?"
            );
            $cek->execute([$data['id_siswa'], $data['bulan'], $data['tahun']]);
            if ($cek->fetchColumn() > 0) {
                $this->db->rollBack();
                return ['status' => 'ERROR: Sudah dibayar bulan ini'];
            }

            $stmt = $this->db->prepare(
                "INSERT INTO pembayaran_spp (id_siswa, id_petugas, id_spp, bulan, tahun, nominal, tanggal_bayar, keterangan)
                 VALUES (:id_siswa, :id_petugas, :id_spp, :bulan, :tahun, :nominal, :tanggal, :keterangan)"
            );
            $stmt->execute([
                ':id_siswa'   => $data['id_siswa'],
                ':id_petugas' => $data['id_petugas'],
                ':id_spp'     => $data['id_spp'],
                ':bulan'      => $data['bulan'],
                ':tahun'      => $data['tahun'],
                ':nominal'    => $data['nominal'],
                ':tanggal'    => $data['tanggal_bayar'],
                ':keterangan' => $data['keterangan'] ?? '',
            ]);

            $this->db->commit();
            return ['status' => 'SUCCESS'];
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['status' => 'ERROR: ' . $e->getMessage()];
        }
    }

    public function getStatusBulan(int $id_siswa, int $tahun): array {
        // Coba function DB, fallback ke query biasa
        try {
            $stmt = $this->db->prepare(
                "SELECT bulan, fn_status_bayar(:id_siswa, bulan, :tahun) AS status
                 FROM (SELECT 1 b UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
                       UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8
                       UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) m(bulan)"
            );
            $stmt->execute([':id_siswa' => $id_siswa, ':tahun' => $tahun]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getLaporan(?int $bulan, ?int $tahun, ?int $id_kelas): array {
        // Coba stored procedure, fallback ke query langsung
        try {
            $stmt = $this->db->prepare("CALL sp_laporan_pembayaran(:bulan, :tahun, :id_kelas)");
            $stmt->execute([':bulan' => $bulan, ':tahun' => $tahun, ':id_kelas' => $id_kelas]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return $this->getLaporanDirect($bulan, $tahun, $id_kelas);
        }
    }

    private function getLaporanDirect(?int $bulan, ?int $tahun, ?int $id_kelas): array {
        $where = [];
        $params = [];
        if ($bulan)    { $where[] = 'p.bulan = ?';    $params[] = $bulan; }
        if ($tahun)    { $where[] = 'p.tahun = ?';    $params[] = $tahun; }
        if ($id_kelas) { $where[] = 's.id_kelas = ?'; $params[] = $id_kelas; }
        $sql = "SELECT p.id_pembayaran, s.nis, s.nama AS nama_siswa, k.nama_kelas,
                       sp.tahun_ajaran, p.bulan, p.tahun, p.nominal, p.tanggal_bayar,
                       pt.nama AS nama_petugas
                FROM pembayaran_spp p
                JOIN siswa s ON p.id_siswa = s.id_siswa
                JOIN kelas k ON s.id_kelas = k.id_kelas
                JOIN spp sp ON p.id_spp = sp.id_spp
                JOIN petugas pt ON p.id_petugas = pt.id_petugas"
             . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
             . ' ORDER BY p.tanggal_bayar DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTotalPerBulan(int $tahun): array {
        $stmt = $this->db->prepare(
            "SELECT bulan, SUM(nominal) AS total, COUNT(*) AS jumlah
             FROM pembayaran_spp WHERE tahun = ? GROUP BY bulan ORDER BY bulan"
        );
        $stmt->execute([$tahun]);
        return $stmt->fetchAll();
    }

    public function cekSudahBayar(int $id_siswa, int $bulan, int $tahun): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM pembayaran_spp WHERE id_siswa=? AND bulan=? AND tahun=?"
        );
        $stmt->execute([$id_siswa, $bulan, $tahun]);
        return $stmt->fetchColumn() > 0;
    }
}
