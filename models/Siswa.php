<?php
require_once __DIR__ . '/BaseModel.php';

class Siswa extends BaseModel {
    protected string $table = 'siswa';

    public function findAll(string $order = 'nama'): array {
        $stmt = $this->db->query(
            "SELECT s.*, k.nama_kelas FROM siswa s
             JOIN kelas k ON s.id_kelas = k.id_kelas
             ORDER BY s.{$order}"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT s.*, k.nama_kelas FROM siswa s
             JOIN kelas k ON s.id_kelas = k.id_kelas
             WHERE s.id_siswa = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO siswa (nis, nama, id_kelas, username, password, alamat, no_hp)
             VALUES (:nis, :nama, :id_kelas, :username, :password, :alamat, :no_hp)"
        );
        return $stmt->execute([
            ':nis'      => $data['nis'],
            ':nama'     => $data['nama'],
            ':id_kelas' => $data['id_kelas'],
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':alamat'   => $data['alamat'] ?? '',
            ':no_hp'    => $data['no_hp'] ?? '',
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE siswa SET nis=:nis, nama=:nama, id_kelas=:id_kelas,
                username=:username, alamat=:alamat, no_hp=:no_hp";
        $params = [
            ':nis'      => $data['nis'],
            ':nama'     => $data['nama'],
            ':id_kelas' => $data['id_kelas'],
            ':username' => $data['username'],
            ':alamat'   => $data['alamat'] ?? '',
            ':no_hp'    => $data['no_hp'] ?? '',
            ':id'       => $id,
        ];
        if (!empty($data['password'])) {
            $sql .= ", password=:password";
            $params[':password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        $sql .= " WHERE id_siswa=:id";
        return $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM siswa WHERE id_siswa = ?");
        return $stmt->execute([$id]);
    }

    public function findByKelas(int $id_kelas): array {
        $stmt = $this->db->prepare("SELECT * FROM siswa WHERE id_kelas = ? ORDER BY nama");
        $stmt->execute([$id_kelas]);
        return $stmt->fetchAll();
    }

    public function search(string $keyword): array {
        $kw = "%{$keyword}%";
        $stmt = $this->db->prepare(
            "SELECT s.*, k.nama_kelas FROM siswa s
             JOIN kelas k ON s.id_kelas = k.id_kelas
             WHERE s.nama LIKE ? OR s.nis LIKE ?"
        );
        $stmt->execute([$kw, $kw]);
        return $stmt->fetchAll();
    }
}
