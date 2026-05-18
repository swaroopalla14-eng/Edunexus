<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Router;

// Simple CORS header
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Serve static files in PHP built-in server
if (php_sapi_name() === 'cli-server') {
    $path = __DIR__ . parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    if (is_file($path)) {
        return false;
    }
}

// Start session mechanism for user login
session_start();

// Include Vite Helper
require_once __DIR__ . '/../src/vite.php';

try {
    $router = new Router();
    
    // Register routes
    require_once __DIR__ . '/../src/routes.php';

    // Dispatch the request
    $router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
