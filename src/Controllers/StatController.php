<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Action;
use App\Repositories\EventRepository;
use App\Repositories\UserRepository;
use App\Services\AuthService;

final class StatController {
    public function __construct(private View $view, private AuthService $authService, private EventRepository $eventRepository, private UserRepository $userRepository) {
    }

    public function stats() 
    {
        $filters = $this->prepareFilters();
        
        $title = 'Stats';
        $currentUser = $this->authService->currentUser();

        $users = $this->userRepository->all(['id', 'email']);
        $actions = Action::cases();

        $events = $this->eventRepository->get($filters);
        
        echo $this->view->render('/admin/stats', compact('currentUser', 'title', 'users', 'actions', 'events', 'filters'));
    }

    public function prepareFilters(): array
    {
        $filters = $_GET ?? [];
        $allowedFilters = [
            // 'date_from',
            // 'date_to', 
            'user_id',
            'action'
        ];

        $filters = array_intersect_key($filters, array_flip($allowedFilters));
        
        $allowedActions = array_map(fn($action) => $action->value, Action::cases());
        
        return array_filter($filters, function($filterValue, $filterIndex) use($allowedActions) {
            if($filterIndex == 'action') {
                return in_array($filterValue, $allowedActions);
            }

            // if($filterIndex == 'date_from') {
            //     return $filterValue != '';
            // }

            // if($filterIndex == 'date_to') {
            //     return $filterValue != '';
            // }

            return $filterValue != '';
        }, ARRAY_FILTER_USE_BOTH);
    }
}