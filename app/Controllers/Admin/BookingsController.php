<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\Booking;

final class BookingsController
{
    public function index(): void
    {
        Auth::requireLogin();
        $status = $_GET['status'] ?? null;
        $date = $_GET['date'] ?? null;
        if ($status === '') {
            $status = null;
        }
        if ($date === '') {
            $date = null;
        }
        view('admin/bookings/index', [
            'title' => 'Bookings',
            'bookings' => Booking::allFiltered($status, $date),
            'status' => $status,
            'date' => $date,
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        Auth::requireLogin();
        $booking = Booking::find((int) $id);
        if (!$booking) {
            flash('error', 'Booking not found.');
            redirect('/admin/bookings');
        }
        view('admin/bookings/show', [
            'title' => 'Booking ' . booking_ref((int) $booking['id']),
            'booking' => $booking,
        ], 'layouts/admin');
    }

    public function updateStatus(string $id): void
    {
        Auth::requireLogin();
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid security token.');
            redirect('/admin/bookings/' . $id);
        }
        $status = (string) ($_POST['status'] ?? '');
        $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Invalid status.');
            redirect('/admin/bookings/' . $id);
        }
        Booking::updateStatus((int) $id, $status);
        flash('success', 'Booking status updated.');
        redirect('/admin/bookings/' . $id);
    }
}
