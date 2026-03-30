<?php
namespace App\Repositories;

use App\Framework\Repository;
use App\Models\User;
use PDO;

class UserRepository extends Repository implements IUserRepository
{
    public function findByEmail(string $email): ?User
    {
        $stmt = $this->getConnection()->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, User::class);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->getConnection()->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, User::class);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(string $name, string $email, string $password): User
    {
        $stmt = $this->getConnection()->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => password_hash($password, PASSWORD_BCRYPT)
        ]);
        return $this->findById((int) $this->getConnection()->lastInsertId());
    }
}