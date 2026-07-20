<?php

declare(strict_types=1);

namespace App\Controllers;

final class AboutController
{
    public function index(): void
    {
        view('about', [
            'title' => 'About Us',
            'meta_description' => 'Voltera Garage brings certified technicians to your driveway for oil changes and essential maintenance.',
        ]);
    }
}
