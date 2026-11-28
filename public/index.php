<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Repositories\EventRepository;
use App\Repositories\UserRepository;
use App\Services\ActivityLogger;
use App\Services\AuthService;

require __DIR__ . '/../vendor/autoload.php';

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

$config = require __DIR__ . '/../config/config.php';


$pdo = Database::connect($config['db']);

$router = new Router();

$view = new View(__DIR__ . '/../template');

$router->get('/', fn() => print 'HOME');

$router->get('/test-login', function() use($pdo) {
    $eventRepository = new EventRepository($pdo);
    $userRepository = new UserRepository($pdo);
    $activityLoggerService = new ActivityLogger($eventRepository);
    $authService = new AuthService($userRepository, $activityLoggerService);

    dd($authService->login('admin@example.com', 'admin123'));
});

$router->get('/login', fn() => print $view->render('auth/login', ['title' => 'Login']));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);