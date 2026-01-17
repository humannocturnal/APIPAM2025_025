<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';
require_once 'config/cors.php';

// Get request URI and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove query string and base path
$uri = parse_url($request_uri, PHP_URL_PATH);
$uri = str_replace('/api/', '', $uri);
$uri = trim($uri, '/');

// Split URI into parts
$uri_parts = explode('/', $uri);

// Route the request
try {
    // Authentication routes
    if ($uri_parts[0] === 'auth') {
        require_once 'routes/auth.php';
    }
    // Dashboard routes
    elseif ($uri_parts[0] === 'dashboard') {
        require_once 'routes/dashboard.php';
    }
    // Pegawai routes
    elseif ($uri_parts[0] === 'pegawai') {
        require_once 'routes/pegawai.php';
    }
    // Training routes
    elseif ($uri_parts[0] === 'training') {
        require_once 'routes/training.php';
    }
    // Training Pegawai routes
    elseif ($uri_parts[0] === 'training-pegawai') {
        require_once 'routes/training_pegawai.php';
    }
    // Cuti routes
    elseif ($uri_parts[0] === 'cuti') {
        require_once 'routes/cuti.php';
    }
    // Pegawai Cuti routes
    elseif ($uri_parts[0] === 'pegawai-cuti') {
        require_once 'routes/pegawai_cuti.php';
    }
    // Pensiun routes
    elseif ($uri_parts[0] === 'pensiun') {
        require_once 'routes/pensiun.php';
    }
    else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint not found',
            'data' => null
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal Server Error: ' . $e->getMessage(),
        'data' => null
    ]);
}
