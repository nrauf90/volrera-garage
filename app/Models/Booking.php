<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Booking
{
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO bookings
             (customer_id, service_id, vehicle_make, vehicle_model, vehicle_year,
              preferred_date, preferred_slot, status, notes)
             VALUES
             (:customer_id, :service_id, :vehicle_make, :vehicle_model, :vehicle_year,
              :preferred_date, :preferred_slot, :status, :notes)'
        );
        $stmt->execute([
            'customer_id' => $data['customer_id'],
            'service_id' => $data['service_id'],
            'vehicle_make' => $data['vehicle_make'],
            'vehicle_model' => $data['vehicle_model'],
            'vehicle_year' => $data['vehicle_year'],
            'preferred_date' => $data['preferred_date'],
            'preferred_slot' => $data['preferred_slot'],
            'status' => $data['status'] ?? 'pending',
            'notes' => $data['notes'] ?? null,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT b.*, c.name AS customer_name, c.email AS customer_email, c.phone AS customer_phone,
                    c.address, c.city, c.zip, s.name AS service_name, s.price AS service_price
             FROM bookings b
             JOIN customers c ON c.id = b.customer_id
             JOIN services s ON s.id = b.service_id
             WHERE b.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function allFiltered(?string $status = null, ?string $date = null): array
    {
        $sql = 'SELECT b.*, c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email,
                       c.address, c.city, c.zip, s.name AS service_name
                FROM bookings b
                JOIN customers c ON c.id = b.customer_id
                JOIN services s ON s.id = b.service_id
                WHERE 1=1';
        $params = [];
        if ($status) {
            $sql .= ' AND b.status = ?';
            $params[] = $status;
        }
        if ($date) {
            $sql .= ' AND b.preferred_date = ?';
            $params[] = $date;
        }
        $sql .= ' ORDER BY b.preferred_date DESC, b.created_at DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $stmt = Database::connection()->prepare('UPDATE bookings SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public static function countForSlot(string $date, string $slot): int
    {
        $stmt = Database::connection()->prepare(
            "SELECT COUNT(*) FROM bookings
             WHERE preferred_date = ? AND preferred_slot = ?
             AND status IN ('pending','confirmed')"
        );
        $stmt->execute([$date, $slot]);
        return (int) $stmt->fetchColumn();
    }

    public static function isSlotAvailable(string $date, string $slot): bool
    {
        $max = (int) config('app.max_bookings_per_slot', 4);
        return self::countForSlot($date, $slot) < $max;
    }

    public static function reportCounts(): array
    {
        $pdo = Database::connection();
        $today = $pdo->query(
            "SELECT COUNT(*) FROM bookings WHERE preferred_date = CURDATE() AND status != 'cancelled'"
        )->fetchColumn();
        $week = $pdo->query(
            "SELECT COUNT(*) FROM bookings
             WHERE preferred_date BETWEEN DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
               AND DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 6 DAY)
             AND status != 'cancelled'"
        )->fetchColumn();
        $month = $pdo->query(
            "SELECT COUNT(*) FROM bookings
             WHERE YEAR(preferred_date) = YEAR(CURDATE())
               AND MONTH(preferred_date) = MONTH(CURDATE())
               AND status != 'cancelled'"
        )->fetchColumn();
        $pending = $pdo->query(
            "SELECT COUNT(*) FROM bookings WHERE status = 'pending'"
        )->fetchColumn();

        return [
            'today' => (int) $today,
            'week' => (int) $week,
            'month' => (int) $month,
            'pending' => (int) $pending,
        ];
    }
}
