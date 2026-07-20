<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Service;

final class ServicesController
{
    public function index(): void
    {
        view('services/index', [
            'title' => 'Our Services',
            'meta_description' => 'Oil changes, filters, battery checks, tire checks, and multi-point inspections — all at your doorstep.',
            'services' => Service::allActive(),
        ]);
    }
}
