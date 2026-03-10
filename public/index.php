<?php

declare(strict_types=1);

require __DIR__ . '/../app/Controllers/BaseController.php';
require __DIR__ . '/../app/Controllers/Home.php';

$routes = require __DIR__ . '/../app/Config/Routes.php';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (! isset($routes[$path])) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

[$class, $method] = $routes[$path];
$controller = new $class();
$controller->{$method}();
