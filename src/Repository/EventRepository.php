<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Action;
use PDO;

final class EventRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(int $userId, Action $action, ?string $target, ?string $ip): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO events SET (user_id, action, target, ip) VALUES (:user_id, :action, :target, :ip)');
        $stmt->execute(['user_id' => $userId, 'action' => $action, 'target' => $target, 'ip' => $ip]);
    }
}
