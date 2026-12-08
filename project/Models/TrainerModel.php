<?php
class TrainerModel {
    private PDO $conn;
    private string $table = "trainers";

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

    public function create(string $trainer_name, string $specialty): bool {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (trainer_name, specialty) VALUES (?, ?)");
        return $stmt->execute([$trainer_name, $specialty]);
    }

    public function update(int $id, string $trainer_name, string $specialty): bool {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET trainer_name = ?, specialty = ? WHERE id = ?");
        return $stmt->execute([$trainer_name, $specialty, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}