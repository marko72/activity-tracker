<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Action;
use App\Models\User;
use App\Repositories\UserRepository;

final class AuthService
{
    public function __construct(private UserRepository $userRepository, private ActivityLoggerService $activityLoggerService) {}

    public function login(string $email, string $password): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if($user === null || !password_verify($password, $user->passwordHash)){
            return false;
        }

        $this->startSession($user->id);

        return true;
    }

    private function startSession(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;

        $this->activityLoggerService->log($userId, Action::Login);
    }

    public function currentUser(): ?User 
    {
        $id = $_SESSION['user_id'] ?? null;

        return $id !== null ? $this->userRepository->findById($id) : null;
    }

    public function logout(): void
    {
        $userId = $_SESSION['user_id'] ?? null;

        if($userId !== null) {
            $this->activityLoggerService->log($userId, Action::Logout);
        }

        $_SESSION = [];
        session_destroy();
    }

    public function isLoggedIn(): bool
    {
        return $this->currentUser() ? true : false;
    }

    public function register(string $email, string $password): int
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        $userId = $this->userRepository->insert($email, $passwordHash);

        $this->activityLoggerService->log($userId, Action::Registration);
        
        $this->startSession($userId);

        return $userId;
    }

    public function emailAlreadyExists(string $email): bool
    {
        return $this->userRepository->findByEmail($email) !== null;
    }
}
