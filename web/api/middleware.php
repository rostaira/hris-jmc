<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function validateToken() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';
    
    if (empty($authHeader) || !preg_match('/Bearer\s+(.*)/', $authHeader, $matches)) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Token tidak ditemukan']);
        exit();
    }
    
    $token = $matches[1];
    $secretKey = 'rahasia_jwt_anda';
    
    try {
        $decoded = JWT::decode($token, new Key($secretKey, 'HS256'));
        return (array) $decoded->data;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Token tidak valid: ' . $e->getMessage()]);
        exit();
    }
}