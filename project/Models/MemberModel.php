<?php
class MemberModel {
    private PDO $conn;
    private string $table = "members";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $name, string $phone, string $join_date): bool {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (name, phone, join_date) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $phone, $join_date]);
    }

    public function update(int $id, string $name, string $phone, string $join_date): bool {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET name = ?, phone = ?, join_date = ? WHERE id = ?");
        return $stmt->execute([$name, $phone, $join_date, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}