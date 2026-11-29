<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use PDO;

final class UserRepository {
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT id, email, password_hash, role FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row ? User::fromRow($row) : null;
    }

    public function findById(int $id): ?User 
    {
        $stmt = $this->pdo->prepare('SELECT id, email, password_hash, role FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? User::fromRow($row) : null;
    }

    public function insert(string $email, string $passwordHash): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (email, password_hash) VALUES (:email, :password_hash)');
        $stmt->execute(['email' => $email, 'password_hash' => $passwordHash]);

        return (int) $this->pdo->lastInsertId();
    }

    public function all(?array $fields = []) 
    {
        $sql = 'SELECT ';
        if(!empty($fields)) {
            $sql .= implode(', ', $fields);
        }

        if(empty($fields)) {
            $sql .= "* ";
        }

        $sql .= " FROM users";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_CLASS);
    }
}