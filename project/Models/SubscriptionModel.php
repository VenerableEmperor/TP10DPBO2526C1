<?php
class SubscriptionModel {
    private PDO $conn;
    private string $table = "subscriptions";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $sql = "SELECT s.*, m.name AS member_name, p.package_name, t.trainer_name 
                FROM {$this->table} s
                JOIN members m ON s.member_id = m.id
                JOIN packages p ON s.package_id = p.id
                JOIN trainers t ON s.trainer_id = t.id
                ORDER BY s.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $member_id, int $package_id, int $trainer_id, string $start_date, string $status): bool {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (member_id, package_id, trainer_id, start_date, status) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$member_id, $package_id, $trainer_id, $start_date, $status]);
    }

    public function update(int $id, int $member_id, int $package_id, int $trainer_id, string $start_date, string $status): bool {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET member_id = ?, package_id = ?, trainer_id = ?, start_date = ?, status = ? WHERE id = ?");
        return $stmt->execute([$member_id, $package_id, $trainer_id, $start_date, $status, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}