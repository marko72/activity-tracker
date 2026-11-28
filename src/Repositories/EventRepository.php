<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Action;
use App\Models\Target;
use PDO;

final class EventRepository
{
    public function __construct(private PDO $pdo) {}

    public function insert(int $userId, Action $action, ?Target $target, ?string $ip): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO events (user_id, action, target, ip) VALUES (:user_id, :action, :target, :ip)');
        $stmt->execute(['user_id' => $userId, 'action' => $action->value, 'target' => $target->value ?? null, 'ip' => $ip]);
    }
}
