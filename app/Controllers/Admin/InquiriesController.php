<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\Inquiry;

final class InquiriesController
{
    public function index(): void
    {
        Auth::requireLogin();
        view('admin/inquiries/index', [
            'title' => 'Inquiries',
            'inquiries' => Inquiry::all(),
        ], 'layouts/admin');
    }

    public function markRead(string $id): void
    {
        Auth::requireLogin();
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid security token.');
            redirect('/admin/inquiries');
        }
        Inquiry::markRead((int) $id);
        flash('success', 'Marked as read.');
        redirect('/admin/inquiries');
    }
}
