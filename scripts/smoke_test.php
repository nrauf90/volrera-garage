<?php

$cookie = tempnam(sys_get_temp_dir(), 'ck');
$ch = curl_init('http://localhost:8000/book');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR => $cookie,
    CURLOPT_COOKIEFILE => $cookie,
]);
$html = curl_exec($ch);
preg_match('/name="_csrf" value="([^"]+)"/', $html, $m);
$csrf = $m[1] ?? '';
$date = date('Y-m-d', strtotime('+3 days'));
$post = http_build_query([
    '_csrf' => $csrf,
    'service_id' => 1,
    'preferred_date' => $date,
    'preferred_slot' => 'morning',
    'vehicle_make' => 'Toyota',
    'vehicle_model' => 'Camry',
    'vehicle_year' => 2019,
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '5551234567',
    'address' => '123 Main St',
    'city' => 'New York',
    'zip' => '10001',
    'notes' => 'Test booking',
]);
curl_setopt_array($ch, [
    CURLOPT_URL => 'http://localhost:8000/book',
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $post,
    CURLOPT_HTTPHEADER => ['X-Requested-With: XMLHttpRequest'],
]);
echo curl_exec($ch), PHP_EOL;

// Admin login
curl_setopt_array($ch, [
    CURLOPT_URL => 'http://localhost:8000/admin/login',
    CURLOPT_POST => false,
    CURLOPT_HTTPGET => true,
]);
$loginHtml = curl_exec($ch);
preg_match('/name="_csrf" value="([^"]+)"/', $loginHtml, $m2);
$csrf2 = $m2[1] ?? '';
curl_setopt_array($ch, [
    CURLOPT_URL => 'http://localhost:8000/admin/login',
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        '_csrf' => $csrf2,
        'email' => 'admin@volteragarage.com',
        'password' => 'Admin@123',
    ]),
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_HEADER => true,
]);
$loginRes = curl_exec($ch);
if (preg_match('/^Location:\s*(.+)$/mi', $loginRes, $loc)) {
    echo 'Admin redirect: ' . trim($loc[1]), PHP_EOL;
} else {
    echo "Admin login response headers partial:\n", substr($loginRes, 0, 400), PHP_EOL;
}

curl_close($ch);
@unlink($cookie);
