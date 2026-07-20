<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;

final class AuthController
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }
        view('admin/login', [
            'title' => 'Admin Login',
        ], null);
    }

    public function login(): void
    {
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid security token.');
            redirect('/admin/login');
        }
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        if ($email === '' || $password === '') {
            flash('error', 'Email and password are required.');
            redirect('/admin/login');
        }
        if (!Auth::attempt($email, $password)) {
            flash('error', 'Invalid credentials.');
            redirect('/admin/login');
        }
        redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/admin/login');
    }
}
