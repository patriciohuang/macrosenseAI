<?php
namespace App\Services;

use App\Models\User;
use App\Repositories\IUserRepository;

class UserService implements IUserService
{
    private IUserRepository $userRepository;

    public function __construct(IUserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function findByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    public function register(string $name, string $email, string $password): User
    {
        if ($this->userRepository->findByEmail($email)) {
            throw new \Exception('Email already in use');
        }
        return $this->userRepository->create($name, $email, $password, 'user');
    }

    public function validateCredentials(string $email, string $password): ?User
    {
        $user = $this->userRepository->findByEmail($email);
        if (!$user || !password_verify($password, $user->password)) {
            return null;
        }
        return $user;
    }
}