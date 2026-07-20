<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Service;
use App\Models\Testimonial;

final class HomeController
{
    public function index(): void
    {
        view('home', [
            'title' => 'Mobile Oil Change & Car Care',
            'meta_description' => 'Voltera Garage comes to you — professional oil changes and basic car maintenance at your driveway. Book online in minutes.',
            'services' => Service::allActive(),
            'testimonials' => Testimonial::featured(),
        ]);
    }
}
