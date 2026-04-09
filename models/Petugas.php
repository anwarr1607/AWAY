<?php
require_once __DIR__ . '/BaseModel.php';

class Petugas extends BaseModel {
    protected string $table = 'petugas';

    public function findAll(string $order = 'nama'): array {
        $stmt = $this->db->query("SELECT id_petugas, nama, username, role, no_hp, is_active, created_at FROM petugas ORDER BY {$order}");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT id_petugas, nama, username, role, no_hp, is_active FROM petugas WHERE id_petugas = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO petugas (nama, username, password, role, no_hp)
             VALUES (:nama, :username, :password, :role, :no_hp)"
        );
        return $stmt->execute([
            ':nama'     => $data['nama'],
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':role'     => $data['role'],
            ':no_hp'    => $data['no_hp'] ?? '',
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE petugas SET nama=:nama, username=:username, role=:role, no_hp=:no_hp";
        $params = [
            ':nama'     => $data['nama'],
            ':username' => $data['username'],
            ':role'     => $data['role'],
            ':no_hp'    => $data['no_hp'] ?? '',
            ':id'       => $id,
        ];
        if (!empty($data['password'])) {
            $sql .= ", password=:password";
            $params[':password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        $sql .= " WHERE id_petugas=:id";
        return $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM petugas WHERE id_petugas = ?");
        return $stmt->execute([$id]);
    }

    public function toggleActive(int $id): bool {
        $stmt = $this->db->prepare("UPDATE petugas SET is_active = NOT is_active WHERE id_petugas = ?");
        return $stmt->execute([$id]);
    }
}
