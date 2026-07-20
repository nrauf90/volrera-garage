<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Mailer;
use App\Core\Validator;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceZip;
use PDOException;

final class BookingController
{
    public function index(): void
    {
        $preselect = isset($_GET['service']) ? (int) $_GET['service'] : null;
        view('booking/index', [
            'title' => 'Book a Visit',
            'meta_description' => 'Schedule doorstep oil change or car care. Pick a service, date, and we come to you.',
            'services' => Service::allActive(),
            'preselect' => $preselect,
        ]);
    }

    public function store(): void
    {
        if (!verify_csrf($_POST['_csrf'] ?? null)) {
            json_response(['ok' => false, 'message' => 'Invalid security token. Refresh and try again.'], 419);
        }

        $v = Validator::make($_POST);
        $v->required('service_id', 'Service')
            ->required('preferred_date', 'Date')->date('preferred_date', 'Date')->futureOrToday('preferred_date', 'Date')
            ->required('preferred_slot', 'Time slot')->in('preferred_slot', ['morning', 'afternoon'], 'Time slot')
            ->required('vehicle_make', 'Make')->maxLength('vehicle_make', 80, 'Make')
            ->required('vehicle_model', 'Model')->maxLength('vehicle_model', 80, 'Model')
            ->required('vehicle_year', 'Year')->integerRange('vehicle_year', 1990, (int) date('Y') + 1, 'Year')
            ->required('name', 'Name')->maxLength('name', 120, 'Name')
            ->required('email', 'Email')->email('email', 'Email')
            ->required('phone', 'Phone')->phone('phone', 'Phone')
            ->required('address', 'Address')->maxLength('address', 255, 'Address')
            ->required('city', 'City')->maxLength('city', 100, 'City')
            ->required('zip', 'ZIP')->zip('zip', 'ZIP')
            ->maxLength('notes', 1000, 'Notes');

        if ($v->fails()) {
            json_response(['ok' => false, 'message' => $v->firstError(), 'errors' => $v->errors()], 422);
        }

        $service = Service::find((int) $v->value('service_id'));
        if (!$service || !(int) $service['is_active']) {
            json_response(['ok' => false, 'message' => 'Selected service is not available.'], 422);
        }

        $zip = substr(preg_replace('/\D/', '', (string) $v->value('zip')) ?? '', 0, 5);
        if (!ServiceZip::covers($zip)) {
            json_response([
                'ok' => false,
                'message' => 'Sorry, we do not currently serve that ZIP code. Contact us to request coverage.',
            ], 422);
        }

        $date = (string) $v->value('preferred_date');
        $slot = (string) $v->value('preferred_slot');
        if (!Booking::isSlotAvailable($date, $slot)) {
            json_response([
                'ok' => false,
                'message' => 'That time slot is full. Please choose another date or slot.',
            ], 422);
        }

        $pdo = Database::connection();
        try {
            $pdo->beginTransaction();
            $customerId = Customer::create([
                'name' => trim((string) $v->value('name')),
                'email' => strtolower(trim((string) $v->value('email'))),
                'phone' => trim((string) $v->value('phone')),
                'address' => trim((string) $v->value('address')),
                'city' => trim((string) $v->value('city')),
                'zip' => $zip,
            ]);
            $bookingId = Booking::create([
                'customer_id' => $customerId,
                'service_id' => (int) $service['id'],
                'vehicle_make' => trim((string) $v->value('vehicle_make')),
                'vehicle_model' => trim((string) $v->value('vehicle_model')),
                'vehicle_year' => (int) $v->value('vehicle_year'),
                'preferred_date' => $date,
                'preferred_slot' => $slot,
                'status' => 'pending',
                'notes' => trim((string) ($v->value('notes') ?? '')) ?: null,
            ]);
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log($e->getMessage());
            json_response(['ok' => false, 'message' => 'Could not save booking. Please try again.'], 500);
        }

        $booking = Booking::find($bookingId);
        $customer = Customer::find($customerId);
        if ($booking && $customer) {
            Mailer::bookingConfirmation($booking, $customer, $service);
        }

        json_response([
            'ok' => true,
            'message' => 'Booking received!',
            'redirect' => url('/book/confirmation/' . $bookingId),
            'reference' => booking_ref($bookingId),
        ]);
    }

    public function confirmation(string $id): void
    {
        $booking = Booking::find((int) $id);
        if (!$booking) {
            http_response_code(404);
            view('errors/404', ['title' => 'Booking Not Found']);
            return;
        }
        view('booking/confirmation', [
            'title' => 'Booking Confirmed',
            'meta_description' => 'Your Voltera Garage visit is confirmed.',
            'booking' => $booking,
            'reference' => booking_ref((int) $booking['id']),
        ]);
    }

    public function availability(): void
    {
        $date = $_GET['date'] ?? '';
        $slot = $_GET['slot'] ?? '';
        $v = Validator::make(['preferred_date' => $date, 'preferred_slot' => $slot]);
        $v->required('preferred_date', 'Date')->date('preferred_date', 'Date')->futureOrToday('preferred_date', 'Date')
            ->required('preferred_slot', 'Slot')->in('preferred_slot', ['morning', 'afternoon'], 'Slot');
        if ($v->fails()) {
            json_response(['ok' => false, 'message' => $v->firstError()], 422);
        }
        $available = Booking::isSlotAvailable($date, $slot);
        $count = Booking::countForSlot($date, $slot);
        $max = (int) config('app.max_bookings_per_slot', 4);
        json_response([
            'ok' => true,
            'available' => $available,
            'remaining' => max(0, $max - $count),
            'message' => $available
                ? "Available — {$max} slots max, " . max(0, $max - $count) . ' left.'
                : 'This slot is full. Pick another time.',
        ]);
    }

    public function checkZip(): void
    {
        $zip = $_GET['zip'] ?? ($_POST['zip'] ?? '');
        $v = Validator::make(['zip' => $zip]);
        $v->required('zip', 'ZIP')->zip('zip', 'ZIP');
        if ($v->fails()) {
            json_response(['ok' => false, 'covered' => false, 'message' => $v->firstError()], 422);
        }
        $covered = ServiceZip::covers((string) $zip);
        json_response([
            'ok' => true,
            'covered' => $covered,
            'message' => $covered
                ? 'Great news — we serve your area!'
                : 'We do not currently cover that ZIP. Contact us to request service.',
        ]);
    }
}
