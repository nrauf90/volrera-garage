<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Mailer;
use App\Core\Validator;
use App\Models\Inquiry;

final class ContactController
{
    public function index(): void
    {
        view('contact', [
            'title' => 'Contact',
            'meta_description' => 'Reach Voltera Garage by phone, email, or contact form. Hours Mon–Sat 8am–6pm.',
        ]);
    }

    public function store(): void
    {
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            if (is_ajax()) {
                json_response(['ok' => false, 'message' => 'Invalid security token.'], 419);
            }
            flash('error', 'Invalid security token.');
            redirect('/contact');
        }

        $v = Validator::make($_POST);
        $v->required('name', 'Name')->maxLength('name', 120, 'Name')
            ->required('email', 'Email')->email('email', 'Email')
            ->phone('phone', 'Phone')
            ->required('message', 'Message')->maxLength('message', 2000, 'Message');

        if ($v->fails()) {
            if (is_ajax()) {
                json_response(['ok' => false, 'message' => $v->firstError(), 'errors' => $v->errors()], 422);
            }
            set_old($_POST);
            flash('error', $v->firstError());
            redirect('/contact');
        }

        $inquiry = [
            'name' => trim((string) $v->value('name')),
            'email' => strtolower(trim((string) $v->value('email'))),
            'phone' => trim((string) ($v->value('phone') ?? '')) ?: null,
            'message' => trim((string) $v->value('message')),
        ];
        $id = Inquiry::create($inquiry);
        $inquiry['id'] = $id;
        Mailer::inquiryAlert($inquiry);
        clear_old();

        if (is_ajax()) {
            json_response(['ok' => true, 'message' => 'Thanks! We will get back to you shortly.']);
        }
        flash('success', 'Thanks! We will get back to you shortly.');
        redirect('/contact');
    }
}
