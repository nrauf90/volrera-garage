<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ServiceZip
{
    public static function covers(string $zip): bool
    {
        $zip = substr(preg_replace('/\D/', '', $zip) ?? '', 0, 5);
        $stmt = Database::connection()->prepare('SELECT 1 FROM service_zips WHERE zip_code = ? LIMIT 1');
        $stmt->execute([$zip]);
        return (bool) $stmt->fetchColumn();
    }

    public static function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM service_zips ORDER BY zip_code');
        return $stmt->fetchAll();
    }
}
