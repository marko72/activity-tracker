<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\AuthService;

final class AuthController
{
    public function __construct(private View $view, private AuthService $authService) {}

    public function showLogin(): void
    {
        echo $this->view->render('auth/login', [
            'title' => 'Login',
            'currentUser' => $this->authService->currentUser(),
        ]);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->authService->login($email, $password)) {
            header('Location: /page-a');
            return;
        }

        http_response_code(422);
        echo $this->view->render('auth/login', [
            'title' => 'Login',
            'error' => 'Invalid email or password.',
            'email' => $email,
        ]);
    }

    public function logout(): void 
    {
        $this->authService->logout();

        header('Location: /login');
    }
}
