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

    public function countsByDay(): ?array
    {
        $sql = <<<'SQL'
            SELECT
                DATE(created_at) AS day,
                SUM(action = 'view_page' AND target = :page_a) as 'page_a_views',
                SUM(action = 'view_page' AND target = :page_b) as 'page_b_views',
                SUM(action = 'button_click' AND target = :buy_cow) as 'buy_cow_clicks',
                SUM(action = 'button_click' AND target = :download) as 'downloads'
            FROM events 
            WHERE action NOT in (:login, :logout, :registration)
            GROUP BY DATE(created_at) 
            ORDER BY day
        SQL;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':page_a' => Target::Page_A->value,
            ':page_b' => Target::Page_B->value,
            ':buy_cow' => Target::BuyCow->value,
            ':download' => Target::Download->value,
            ':login' => Action::Login->value,
            ':logout' => Action::Logout->value,
            ':registration' => Action::Registration->value,
        ]);

        return $stmt->fetchAll();
    }

    public function get(array $filters, int $limit, int $offset): array
    {
        $sql = <<<'SQL'
            SELECT
                events.created_at AS created_at,
                users.email AS 'email',
                action,
                target
            FROM events
            INNER JOIN users ON events.user_id = users.id
        SQL;

        [$where, $params] = $this->buildWhere($filters);
        $params['limit'] = $limit;
        $params['offset'] = $offset;

        $sql .= $where;

        $sql .= ' ORDER BY events.created_at DESC, events.id DESC';
        $sql .= ' LIMIT :limit OFFSET :offset';
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(array $filters): int 
    {
        [$whereSql, $params] = $this->buildWhere($filters);

        $sql = 'SELECT COUNT(*) FROM events' . $whereSql;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();    
    }

    private function buildWhere(array $filters): array 
    {
        $where = [];
        $params = [];

        if (isset($filters['user_id'])) {
            $where[] = 'events.user_id = :user_id';
            $params['user_id'] = $filters['user_id'];
        }

        if (isset($filters['action'])) {
            $where[] = 'events.action = :action';
            $params['action'] = $filters['action'];
        }

        if (isset($filters['date_from'])) {
            $where[] = 'events.created_at >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }

        if (isset($filters['date_to'])) {
            $where[] = 'events.created_at < :date_to + INTERVAL 1 DAY';
            $params['date_to'] = $filters['date_to'];
        }

        $whereSql = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        return [$whereSql, $params];
    }

}
