<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Role;

final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly string $passwordHash,
        public readonly Role $role,
    ) {}


    public static function fromRow(array $row): self 
    {
        return new self(
            $row['id'],
            $row['email'],
            $row['password_hash'],
            Role::from($row['role']),
        );
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }
}
