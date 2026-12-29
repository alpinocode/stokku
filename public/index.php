<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));


ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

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

$helperFiles = [
    BASE_PATH . '/app/Helpers/pagination.php',
    BASE_PATH . '/app/Helpers/format.php',
    BASE_PATH . '/app/Helpers/response.php',
];
foreach ($helperFiles as $helperFile) {
    if (is_file($helperFile)) {
        require_once $helperFile;
    }
}

$routes = require BASE_PATH . '/routes/route.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = $requestPath === '/' ? '/' : rtrim($requestPath, '/');

$matchedRoute = null;
$routeParams = [];

$routeKey = $method . ' ' . $path;
if (isset($routes[$routeKey])) {
    $matchedRoute = $routes[$routeKey];
} else {
    foreach ($routes as $routePattern => $handler) {
        [$routeMethod, $patternPath] = explode(' ', $routePattern, 2);
        if ($routeMethod !== $method) {
            continue;
        }

        $patternRegex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $patternPath);
        $patternRegex = '#^' . $patternRegex . '$#';

        if (preg_match($patternRegex, $path, $matches)) {
            array_shift($matches);
            $matchedRoute = $handler;
            $routeParams = $matches;
            break;
        }
    }
}

if ($matchedRoute === null) {
    http_response_code(404);
    $errorPage = BASE_PATH . '/views/errors/404.php';
    if (is_file($errorPage)) {
        require $errorPage;
    } else {
        echo '404 - Halaman tidak ditemukan';
    }
    exit;
}

[$controllerClass, $action] = $matchedRoute;
$controller = new $controllerClass();
$controller->$action(...$routeParams);
