<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\EventRepository;
use App\Services\AuthService;

final class ReportController {
    public function __construct(
        private View $view,
        private EventRepository $eventRepository,
        private AuthService $authService,
    )
    {
    }

    public function report() 
    {
        $title = 'Report';
        $daily = $this->eventRepository->countsByDay();
        $currentUser = $this->authService->currentUser();

        echo $this->view->render('/admin/report/index', compact('title', 'daily', 'currentUser'));
    }
}