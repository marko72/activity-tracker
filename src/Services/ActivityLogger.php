<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Action;
use App\Repositories\EventRepository;

final class ActivityLogger {
    public function __construct(private EventRepository $eventRepository)
    {
    }

    public function log(int $userId, Action $action, ?string $target = null): void
    {
        $this->eventRepository->insert($userId, $action, $target, $_SERVER['REMOTE_ADDR'] ?? null);
    }
}