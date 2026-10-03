<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$publicRoot = realpath(__DIR__);
$requestedFile = realpath(__DIR__ . $requestPath);

if (
    $requestPath !== '/'
    && $publicRoot !== false
    && $requestedFile !== false
    && str_starts_with($requestedFile, $publicRoot . DIRECTORY_SEPARATOR)
    && is_file($requestedFile)
) {
    return false;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

$routes = require BASE_PATH . '/routes/route.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = $requestPath;
$path = $path === '/' ? '/' : rtrim($path, '/');
$route = $routes[$method . ' ' . $path] ?? null;

if ($route === null) {
    http_response_code(404);
    echo '404 - Halaman tidak ditemukan';
    exit;
}

[$controllerClass, $action] = $route;
(new $controllerClass())->$action();