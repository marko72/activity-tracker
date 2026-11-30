<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\EventRepository;

final class ReportController {
    public function __construct(
        private View $view,
        private EventRepository $eventRepository,
    )
    {
    }

    public function report() 
    {
        $title = 'Report';
        $daily = $this->eventRepository->countsByDay();

        echo $this->view->render('/admin/report/index', compact('title', 'daily'));
    }
}