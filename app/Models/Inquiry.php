<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Inquiry
{
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO inquiries (name, email, phone, message) VALUES (:name, :email, :phone, :message)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function all(): array
    {
        $stmt = Database::connection()->query(
            'SELECT * FROM inquiries ORDER BY created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public static function markRead(int $id): bool
    {
        $stmt = Database::connection()->prepare('UPDATE inquiries SET is_read = 1 WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function unreadCount(): int
    {
        return (int) Database::connection()
            ->query('SELECT COUNT(*) FROM inquiries WHERE is_read = 0')
            ->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM inquiries WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
