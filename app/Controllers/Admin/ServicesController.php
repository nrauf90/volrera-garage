<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Validator;
use App\Models\Service;

final class ServicesController
{
    public function index(): void
    {
        Auth::requireLogin();
        view('admin/services/index', [
            'title' => 'Services',
            'services' => Service::all(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        Auth::requireLogin();
        view('admin/services/form', [
            'title' => 'Add Service',
            'service' => null,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Auth::requireLogin();
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid security token.');
            redirect('/admin/services/create');
        }
        $data = $this->validated();
        if ($data === null) {
            redirect('/admin/services/create');
        }
        Service::create($data);
        flash('success', 'Service created.');
        redirect('/admin/services');
    }

    public function edit(string $id): void
    {
        Auth::requireLogin();
        $service = Service::find((int) $id);
        if (!$service) {
            flash('error', 'Service not found.');
            redirect('/admin/services');
        }
        view('admin/services/form', [
            'title' => 'Edit Service',
            'service' => $service,
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        Auth::requireLogin();
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid security token.');
            redirect('/admin/services/' . $id . '/edit');
        }
        if (!Service::find((int) $id)) {
            flash('error', 'Service not found.');
            redirect('/admin/services');
        }
        $data = $this->validated();
        if ($data === null) {
            redirect('/admin/services/' . $id . '/edit');
        }
        Service::update((int) $id, $data);
        flash('success', 'Service updated.');
        redirect('/admin/services');
    }

    public function destroy(string $id): void
    {
        Auth::requireLogin();
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid security token.');
            redirect('/admin/services');
        }
        try {
            Service::delete((int) $id);
            flash('success', 'Service deleted.');
        } catch (\Throwable $e) {
            flash('error', 'Cannot delete service that has bookings. Deactivate it instead.');
        }
        redirect('/admin/services');
    }

    private function validated(): ?array
    {
        $v = Validator::make($_POST);
        $v->required('name', 'Name')->maxLength('name', 150, 'Name')
            ->required('description', 'Description')
            ->required('price', 'Price')
            ->required('duration_mins', 'Duration');
        if ($v->fails()) {
            set_old($_POST);
            flash('error', $v->firstError());
            return null;
        }
        $name = trim((string) $v->value('name'));
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') {
            $slug = Service::slugify($name);
        } else {
            $slug = Service::slugify($slug);
        }
        clear_old();
        return [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) $v->value('description')),
            'price' => (float) $v->value('price'),
            'duration_mins' => (int) $v->value('duration_mins'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ];
    }
}
