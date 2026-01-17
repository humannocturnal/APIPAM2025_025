<?php
// JWT Middleware untuk verify token di setiap request
require_once __DIR__ . '/../config/jwt.php';

function verifyJWT() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';
    
    if (empty($authHeader)) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Token tidak ditemukan',
            'data' => null
        ]);
        exit;
    }
    
    // Extract token from "Bearer {token}"
    $token = str_replace('Bearer ', '', $authHeader);
    
    try {
        $payload = JWT::decode($token);
        return $payload; // Return decoded payload (user_id, email, dll)
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage(),
            'data' => null
        ]);
        exit;
    }
}
