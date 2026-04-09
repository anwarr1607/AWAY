<?php
require_once __DIR__ . '/BaseModel.php';

class Kelas extends BaseModel {
    protected string $table = 'kelas';

    public function findAll(string $order = 'tingkat'): array {
        $stmt = $this->db->query("SELECT * FROM kelas ORDER BY tingkat, nama_kelas");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM kelas WHERE id_kelas = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO kelas (nama_kelas, tingkat, jurusan) VALUES (:nama_kelas, :tingkat, :jurusan)"
        );
        return $stmt->execute([
            ':nama_kelas' => $data['nama_kelas'],
            ':tingkat'    => $data['tingkat'],
            ':jurusan'    => $data['jurusan'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE kelas SET nama_kelas=:nama_kelas, tingkat=:tingkat, jurusan=:jurusan WHERE id_kelas=:id"
        );
        return $stmt->execute([
            ':nama_kelas' => $data['nama_kelas'],
            ':tingkat'    => $data['tingkat'],
            ':jurusan'    => $data['jurusan'],
            ':id'         => $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM kelas WHERE id_kelas = ?");
        return $stmt->execute([$id]);
    }
}
