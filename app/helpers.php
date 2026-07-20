<?php

declare(strict_types=1);

function config(?string $key = null, mixed $default = null): mixed
{
    static $config;
    if ($config === null) {
        $config = require __DIR__ . '/Config/config.php';
    }
    if ($key === null) {
        return $config;
    }
    $parts = explode('.', $key);
    $value = $config;
    foreach ($parts as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Relative app base (empty when public/ is the web root). */
function base_path(): string
{
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($script === '/' || $script === '.' || $script === '') {
        return '';
    }
    return rtrim($script, '/');
}

function url(string $path = ''): string
{
    $path = trim($path);
    if ($path === '' || $path === '/') {
        return base_path() . '/';
    }
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return base_path() . '/assets/' . ltrim($path, '/');
}

/** Absolute URL for emails / canonical (uses config app.url). */
function absolute_url(string $path = ''): string
{
    $base = rtrim((string) config('app.url', ''), '/');
    $path = '/' . ltrim($path, '/');
    return $base . ($path === '/' ? '' : $path);
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $token);
}

function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function old(string $key, string $default = ''): string
{
    return e((string) ($_SESSION['_old'][$key] ?? $default));
}

function set_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function view(string $name, array $data = [], ?string $layout = 'layouts/main'): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/Views/' . str_replace('.', '/', $name) . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException("View not found: {$name}");
    }
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    if ($layout === null) {
        echo $content;
        return;
    }
    $layoutFile = __DIR__ . '/Views/' . str_replace('.', '/', $layout) . '.php';
    require $layoutFile;
}

function is_ajax(): bool
{
    return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function money(float|string $amount): string
{
    return '$' . number_format((float) $amount, 2);
}

function booking_ref(int $id): string
{
    return 'VG-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}
