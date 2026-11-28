<?php

declare(strict_types=1);

if (!function_exists('dump')) {
    function dump(mixed ...$vars): void
    {
        $browser = PHP_SAPI !== 'cli';

        foreach ($vars as $var) {
            if ($browser) echo '<pre>';
            var_dump($var);
            if ($browser) echo '</pre>';
        }
    }
}

if (!function_exists('dd')) {
    function dd(mixed ...$vars): never
    {
        dump(...$vars);
        exit;
    }
}