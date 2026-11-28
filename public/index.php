<?php
declare(strict_types=1);

use App\Controllers\AuthController;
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

// REPOSITORIES
$eventRepository = new EventRepository($pdo);
$userRepository = new UserRepository($pdo);

// SERVICES
$activityLoggerService = new ActivityLogger($eventRepository);
$authService = new AuthService($userRepository, $activityLoggerService);

$authController = new AuthController($view, $authService);

$router->get('/', function () use($authService) {
    $user = $authService->currentUser();
    
    echo $user !== null ? "Logged as: " . $user->email : "Home | Not Logged In";
});

$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);