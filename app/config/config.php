<?php
// Application configuration. For XAMPP in htdocs/online-car-rent, keep this default.
// Brand updated to a premium Scandinavian automotive rental identity.
define('APP_NAME', 'Nordvale Drive');
define('APP_ENV', 'development');
define('BASE_URL', 'https://car-rental-system.fwh.is');

define('DB_HOST', 'sql312.infinityfree.com');
define('DB_NAME', 'if0_41986979_car_rental');
define('DB_USER', 'if0_41986979');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD_HERE');
define('DB_CHARSET', 'utf8mb4');

define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2MB

define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');

define('BRAND_TAGLINE', 'Reserved mobility for modern journeys.');
define('BRAND_EMAIL', 'concierge@nordvale.test');
define('BRAND_PHONE', '+880 1700 000 100');
define('BRAND_LOCATION', 'Dhaka, Bangladesh');

if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}

function app_path(string $path = ''): string
{
    return APP_PATH . ($path ? '/' . ltrim($path, '/') : '');
}

function public_path(string $path = ''): string
{
    return PUBLIC_PATH . ($path ? '/' . ltrim($path, '/') : '');
}

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . ($path ? '/' . ltrim($path, '/') : '');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function image_url(?string $path, string $fallback = 'assets/images/car-placeholder.svg'): string
{
    if (!$path) {
        return url($fallback);
    }
    return url(ltrim($path, '/'));
}

// Premium fallback images for cars that were created before image upload was added.
// Uploaded car images still have priority.
function car_image(array $car): string
{
    if (!empty($car['image_path'])) {
        return image_url($car['image_path']);
    }

    $type = strtolower((string)($car['type'] ?? ''));
    $name = strtolower((string)($car['name'] ?? ''));

    if (str_contains($type, 'microbus')) {
        return asset('images/fleet-microbus.svg');
    }
    if (str_contains($type, 'pick')) {
        return asset('images/fleet-pickup.svg');
    }
    if (str_contains($type, 'suv') || str_contains($name, 'prado')) {
        return asset('images/fleet-suv.svg');
    }
    if (str_contains($type, 'luxury') || str_contains($name, 'bmw')) {
        return asset('images/fleet-executive.svg');
    }
    return asset('images/fleet-sedan.svg');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '৳' . number_format((float)$amount, 2);
}
