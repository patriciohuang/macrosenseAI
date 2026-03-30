<?php
namespace App\Middleware;

use App\Config;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class AuthMiddleware
{
    public static function generateToken(object $user): string
    {
        $payload = [
            'iat'  => time(),
            'exp'  => time() + (60 * 60 * 24),
            'id'   => $user->id,
            'name' => $user->name
        ];
        return JWT::encode($payload, Config::JWT_SECRET, 'HS256');
    }

    public static function verify(): array
    {
        $headers = getallheaders();
        $auth    = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (!str_starts_with($auth, 'Bearer ')) {
            http_response_code(401);
            die(json_encode(['error' => 'Unauthorized']));
        }

        try {
            $decoded = JWT::decode(substr($auth, 7), new Key(Config::JWT_SECRET, 'HS256'));
            return (array) $decoded;
        } catch (Exception $e) {
            http_response_code(401);
            die(json_encode(['error' => 'Invalid or expired token']));
        }
    }
}