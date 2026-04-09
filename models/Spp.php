<?php
require_once __DIR__ . '/BaseModel.php';

class Spp extends BaseModel {
    protected string $table = 'spp';

    public function findAll(string $order = 'tahun_ajaran'): array {
        $stmt = $this->db->query(
            "SELECT s.*, k.nama_kelas FROM spp s
             JOIN kelas k ON s.id_kelas = k.id_kelas
             ORDER BY s.tahun_ajaran DESC, k.nama_kelas"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT s.*, k.nama_kelas FROM spp s
             JOIN kelas k ON s.id_kelas = k.id_kelas
             WHERE s.id_spp = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO spp (tahun_ajaran, id_kelas, nominal, keterangan)
             VALUES (:tahun_ajaran, :id_kelas, :nominal, :keterangan)"
        );
        return $stmt->execute([
            ':tahun_ajaran' => $data['tahun_ajaran'],
            ':id_kelas'     => $data['id_kelas'],
            ':nominal'      => $data['nominal'],
            ':keterangan'   => $data['keterangan'] ?? '',
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE spp SET tahun_ajaran=:tahun_ajaran, id_kelas=:id_kelas,
             nominal=:nominal, keterangan=:keterangan WHERE id_spp=:id"
        );
        return $stmt->execute([
            ':tahun_ajaran' => $data['tahun_ajaran'],
            ':id_kelas'     => $data['id_kelas'],
            ':nominal'      => $data['nominal'],
            ':keterangan'   => $data['keterangan'] ?? '',
            ':id'           => $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM spp WHERE id_spp = ?");
        return $stmt->execute([$id]);
    }

    public function findByKelas(int $id_kelas, string $tahun_ajaran): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM spp WHERE id_kelas = ? AND tahun_ajaran = ? LIMIT 1"
        );
        $stmt->execute([$id_kelas, $tahun_ajaran]);
        return $stmt->fetch();
    }
}
