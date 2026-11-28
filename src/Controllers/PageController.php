<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Action;
use App\Models\Target;
use App\Services\ActivityLoggerService;
use App\Services\AuthService;
use Throwable;

final class PageController {
    public function __construct(private View $view, private AuthService $authService, private ActivityLoggerService $activityLoggerService)
    {
    }

    public function pageA(): void
    {
        $currentUser = $this->authService->currentUser();
        $this->activityLoggerService->log($currentUser->id, Action::ViewPage, Target::Page_A);

        echo $this->view->render('page_a', compact('currentUser'));
    }

    public function pageB(): void
    {
        $currentUser = $this->authService->currentUser();
        $this->activityLoggerService->log($currentUser->id, Action::ViewPage, Target::Page_B);

        echo $this->view->render('page_b', compact('currentUser'));
    }

    public function buyCow(): void 
    {
        $this->activityLoggerService->log($this->authService->currentUser()->id, Action::ButtonClick, Target::BuyCow);

        header('Content-Type: application/json');
        echo json_encode(['ok' => true]);
    }

    public function download(): void
    {
        $currentUser = $this->authService->currentUser();
        $this->activityLoggerService->log($currentUser->id, Action::ButtonClick, Target::Download);

        $path = __DIR__ . '/../../storage/dummy.exe';

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="dummy.exe"');
        header('Content-Length: '. filesize($path));

        readfile($path);
    }
}