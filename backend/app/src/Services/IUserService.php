<?php
namespace App\Services;

use App\Models\User;

interface IUserService
{
    public function findByEmail(string $email): ?User;
    public function register(string $name, string $email, string $password): User;
    public function validateCredentials(string $email, string $password): ?User;
}