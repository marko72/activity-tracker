<?php

declare(strict_types=1);

namespace App\Models;

enum Target: string
{
    case Page_A = 'page_a';
    case Page_B = 'page_b';
    case BuyCow = 'buy_cow';
    case Download = 'download';
}