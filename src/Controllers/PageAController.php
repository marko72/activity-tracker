<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\AuthService;

final class PageAController {
    public function __construct(private View $view, private AuthService $authService)
    {
    }

    public function pageA() 
    {
        // dd($this->authService->currentUser());

        echo $this->view->render('page_a', ['currentUser' => $this->authService->currentUser()]);
    }
}