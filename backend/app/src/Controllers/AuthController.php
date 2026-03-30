<?php
namespace App\Controllers;

use App\Services\IUserService;
use App\Middleware\AuthMiddleware;

class AuthController
{
    private IUserService $userService;

    public function __construct(IUserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            http_response_code(422);
            echo json_encode(['error' => 'Name, email and password are required']);
            return;
        }

        try {
            $user  = $this->userService->register($data['name'], $data['email'], $data['password']);
            $token = AuthMiddleware::generateToken($user);
            http_response_code(201);
            echo json_encode(['user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ], 'token' => $token]);
        } catch (\Exception $e) {
            http_response_code(409);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function login(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(422);
            echo json_encode(['error' => 'Email and password are required']);
            return;
        }

        $user = $this->userService->validateCredentials($data['email'], $data['password']);

        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        $token = AuthMiddleware::generateToken($user);
        echo json_encode(['user' => [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
        ], 'token' => $token]);
    }
}