<?php

declare(strict_types=1);

use App\Controllers\AboutController;
use App\Controllers\Admin\AuthController as AdminAuthController;
use App\Controllers\Admin\BookingsController as AdminBookingsController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\InquiriesController as AdminInquiriesController;
use App\Controllers\Admin\ServicesController as AdminServicesController;
use App\Controllers\BookingController;
use App\Controllers\ContactController;
use App\Controllers\HomeController;
use App\Controllers\ServicesController;
use App\Core\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/services', [ServicesController::class, 'index']);
$router->get('/book', [BookingController::class, 'index']);
$router->post('/book', [BookingController::class, 'store']);
$router->get('/book/confirmation/{id}', [BookingController::class, 'confirmation']);
$router->get('/api/availability', [BookingController::class, 'availability']);
$router->get('/api/zip-check', [BookingController::class, 'checkZip']);
$router->post('/api/zip-check', [BookingController::class, 'checkZip']);
$router->get('/about', [AboutController::class, 'index']);
$router->get('/contact', [ContactController::class, 'index']);
$router->post('/contact', [ContactController::class, 'store']);

$router->get('/admin/login', [AdminAuthController::class, 'loginForm']);
$router->post('/admin/login', [AdminAuthController::class, 'login']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);
$router->get('/admin', [DashboardController::class, 'index']);
$router->get('/admin/bookings', [AdminBookingsController::class, 'index']);
$router->get('/admin/bookings/{id}', [AdminBookingsController::class, 'show']);
$router->post('/admin/bookings/{id}/status', [AdminBookingsController::class, 'updateStatus']);
$router->get('/admin/services', [AdminServicesController::class, 'index']);
$router->get('/admin/services/create', [AdminServicesController::class, 'create']);
$router->post('/admin/services', [AdminServicesController::class, 'store']);
$router->get('/admin/services/{id}/edit', [AdminServicesController::class, 'edit']);
$router->post('/admin/services/{id}', [AdminServicesController::class, 'update']);
$router->post('/admin/services/{id}/delete', [AdminServicesController::class, 'destroy']);
$router->get('/admin/inquiries', [AdminInquiriesController::class, 'index']);
$router->post('/admin/inquiries/{id}/read', [AdminInquiriesController::class, 'markRead']);

return $router;
