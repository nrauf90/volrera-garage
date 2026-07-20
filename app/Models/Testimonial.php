<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Testimonial
{
    public static function featured(): array
    {
        $stmt = Database::connection()->query(
            'SELECT * FROM testimonials WHERE is_featured = 1 ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }
}
