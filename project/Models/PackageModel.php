<?php
class PackageModel {
    private PDO $conn;
    private string $table = "packages";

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

    public function create(string $package_name, float $price, int $duration_days): bool {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (package_name, price, duration_days) VALUES (?, ?, ?)");
        return $stmt->execute([$package_name, $price, $duration_days]);
    }

    public function update(int $id, string $package_name, float $price, int $duration_days): bool {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET package_name = ?, price = ?, duration_days = ? WHERE id = ?");
        return $stmt->execute([$package_name, $price, $duration_days, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}