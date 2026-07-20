<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\Booking;
use App\Models\Inquiry;

final class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();
        view('admin/dashboard', [
            'title' => 'Dashboard',
            'reports' => Booking::reportCounts(),
            'recent' => array_slice(Booking::allFiltered(), 0, 8),
            'unread' => Inquiry::unreadCount(),
        ], 'layouts/admin');
    }
}
