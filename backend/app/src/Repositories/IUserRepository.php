<?php
namespace App\Repositories;

use App\Models\User;

interface IUserRepository
{
    public function findByEmail(string $email): ?User;
    public function findById(int $id): ?User;
    public function create(string $name, string $email, string $password): User;
}