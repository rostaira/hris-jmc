<?php

require '../../vendor/autoload.php';
require '../../yii-init.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Header JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit();
}

// Ambil data
$input = json_decode(file_get_contents('php://input'), true);
$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

// Validasi input
if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Username dan password wajib diisi']);
    exit();
}

// Cek user di database
$conn = Yii::$app->db;
$query = "SELECT * FROM user WHERE username = :username";
$user = $conn->createCommand($query, [':username' => $username])->queryOne();

if (!$user) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Username atau password salah']);
    exit();
}

// Verifikasi password
if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Username atau password salah']);
    exit();
}

// Buat JWT token
$secretKey = 'rahasia_jwt_anda';
$issuedAt = time();
$expiration = $issuedAt + (60 * 60 * 24); // 24 jam

$payload = [
    'iat' => $issuedAt,
    'exp' => $expiration,
    'data' => [
        'id' => $user['id'],
        'username' => $user['username'],
        'nama' => $user['nama'],
        'role' => $user['id_role']
    ]
];

$token = JWT::encode($payload, $secretKey, 'HS256');

// Log aktivitas login
$logQuery = "INSERT INTO activities (title, content, created_by, created_at) VALUES (:title, :content, :user_id, NOW())";
$conn->createCommand($logQuery, [
    ':title' => 'Login Aplikasi',
    ':content' => "User '{$user['nama']}' melakukan login ke sistem",
    ':user_id' => $user['id']
])->execute();

// Response
http_response_code(200);
echo json_encode([
    'status' => 'success',
    'message' => 'Login berhasil',
    'data' => [
        'token' => $token,
        'expires_in' => 86400,
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'nama' => $user['nama'],
            'role' => $user['id_role']
        ]
    ]
]);