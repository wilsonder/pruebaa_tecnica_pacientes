<?php

namespace App\Controllers;

use App\Models\User;
use Firebase\JWT\JWT;
use Dotenv\Dotenv;

class UserController {
    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['email']) || !isset($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Incomplete data']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($data['email']);

        if ($user && password_verify($data['password'], $user['password'])) {
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
            $dotenv->safeLoad();
            
            $key = $_ENV['JWT_SECRET'];
            $payload = [
                'iss' => "http://localhost",
                'aud' => "http://localhost",
                'iat' => time(),
                'exp' => time() + (60 * 60), // 1 hour
                'data' => [
                    'id' => $user['id'],
                    'email' => $user['email']
                ]
            ];

            $jwt = JWT::encode($payload, $key, 'HS256');

            echo json_encode(['message' => 'Login successful', 'token' => $jwt]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
        }
    }
    
    // Helper to validate token (can be middleware)
    public static function validateToken() {
        $headers = apache_request_headers();
        $token = null;

        if (isset($headers['Authorization'])) {
            $matches = [];
            if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
                $token = $matches[1];
            }
        }

        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'No token provided']);
            exit;
        }

        try {
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
            $dotenv->safeLoad();
            $key = $_ENV['JWT_SECRET'];
            $decoded = JWT::decode($token, new \Firebase\JWT\Key($key, 'HS256'));
            return $decoded->data;
        } catch (\Exception $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Access denied', 'message' => $e->getMessage()]);
            exit;
        }
    }
}
