<?php
declare(strict_types=1);

namespace App\Models;

enum Role : string
{
    case User = 'user';
    case Admin = 'admin';
}