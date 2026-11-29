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

        $pagination = $this->paginate($filters);
        
        $title = 'Stats';
        $currentUser = $this->authService->currentUser();

        $users = $this->userRepository->all(['id', 'email']);
        $actions = Action::cases();

        $events = $this->eventRepository->get($filters, $pagination['perPage'], $pagination['offset']);
        
        echo $this->view->render('/admin/stats/index', compact('currentUser', 'title', 'users', 'actions', 'events', 'filters', 'pagination'));
    }

    private function paginate(array $filters): array
    {
        $perPage = 20;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $totalEvents = $this->eventRepository->count($filters);
        $totalPages = max(1, (int) ceil($totalEvents / $perPage));
        $page = min($page, $totalPages);

        $offset = ($page - 1) * $perPage;

        return [
            'page' => $page,
            'perPage' => $perPage,
            'offset' => $offset,
            'total' => $totalEvents,
            'lastPage' => $totalPages,
        ];
    }

    public function prepareFilters(): array
    {
        $filters = $_GET ?? [];
        $allowedFilters = [
            'date_from',
            'date_to', 
            'user_id',
            'action'
        ];

        $filters = array_intersect_key($filters, array_flip($allowedFilters));
        
        $allowedActions = array_map(fn($action) => $action->value, Action::cases());
        
        return array_filter($filters, function($filterValue, $filterIndex) use($allowedActions) {
            if($filterIndex == 'action') {
                return in_array($filterValue, $allowedActions);
            }

            return $filterValue != '';
        }, ARRAY_FILTER_USE_BOTH);
    }
}