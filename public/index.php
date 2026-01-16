<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\UserController;
use App\Controllers\PatientController;

// CORS headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$router = new Router();

// Test Route
$router->get('/api/test', function() {
    echo json_encode(['message' => 'API works!']);
});

// Serve Frontend
$router->get('/', function() {
    header("Content-Type: text/html; charset=UTF-8");
    readfile(__DIR__ . '/index.html');
});

// Auth Routes
$router->post('/api/login', [UserController::class, 'login']);

// Patient Routes
$router->get('/api/patients', [PatientController::class, 'index']);
$router->post('/api/patients', [PatientController::class, 'store']);
$router->get('/api/patients/{id}', [PatientController::class, 'show']);
$router->post('/api/patients/{id}', [PatientController::class, 'update']); // Using POST for update to handle potential file quirks easily, or client preference.
$router->delete('/api/patients/{id}', [PatientController::class, 'delete']);

// Resource Routes
$router->get('/api/resources', [PatientController::class, 'getResources']);
$router->get('/api/municipios/{id}', [PatientController::class, 'getMunicipios']);

$router->dispatch();
