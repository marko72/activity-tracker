<?php

declare(strict_types=1);

namespace App\Core;

final class Paginator
{
    public static function paginate(int $total, int $page, int $perPage = 20): array
    {
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $lastPage);

        return [
            'page' => $page,
            'perPage' => $perPage,
            'offset' => ($page - 1) * $perPage,
            'total' => $total,
            'lastPage' => $lastPage,
        ];
    }
}