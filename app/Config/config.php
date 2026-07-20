<?php

/**
 * Base configuration. Override secrets in config.local.php (gitignored).
 */

$local = [];
$localFile = __DIR__ . '/config.local.php';
if (is_file($localFile)) {
    $local = require $localFile;
}

return array_replace_recursive([
    'app' => [
        'name' => 'Voltera Garage',
        'url' => 'http://localhost:8000',
        'timezone' => 'America/New_York',
        'debug' => true,
        'phone' => '(555) 123-4567',
        'email' => 'hello@volteragarage.com',
        'address' => 'Serving your driveway — mobile service',
        'hours' => 'Mon–Sat 8:00 AM – 6:00 PM',
        'website' => 'https://volteragarage.com',
        'max_bookings_per_slot' => 4,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'doorstep_auto_care',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'enabled' => false,
        'from_email' => 'noreply@volteragarage.com',
        'from_name' => 'Voltera Garage',
        'admin_email' => 'admin@volteragarage.com',
        'smtp_host' => 'smtp.mailtrap.io',
        'smtp_port' => 587,
        'smtp_user' => '',
        'smtp_pass' => '',
        'smtp_secure' => 'tls',
    ],
], $local);
