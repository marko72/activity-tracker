<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Action;
use App\Models\Target;
use App\Repositories\EventRepository;

final class ActivityLoggerService {
    public function __construct(private EventRepository $eventRepository)
    {
    }

    public function log(int $userId, Action $action, ?Target $target = null): void
    {
        $this->eventRepository->insert($userId, $action, $target, $_SERVER['REMOTE_ADDR'] ?? null);
    }
}