<?php
require_once __DIR__ . '/../config/database.php';

abstract class BaseModel {
    protected PDO $db;
    protected string $table;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll(string $order = 'id'): array {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$order}");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $pk = 'id_' . rtrim($this->table, 's');
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$pk} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function delete(int $id): bool {
        $pk = 'id_' . rtrim($this->table, 's');
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$pk} = ?");
        return $stmt->execute([$id]);
    }

    public function lastInsertId(): string {
        return $this->db->lastInsertId();
    }
}
