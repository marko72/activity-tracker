<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\PageController;
use App\Controllers\ReportController;
use App\Controllers\StatController;
use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Repositories\EventRepository;
use App\Repositories\UserRepository;
use App\Services\ActivityLoggerService;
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
$activityLoggerService = new ActivityLoggerService($eventRepository);
$authService = new AuthService($userRepository, $activityLoggerService);


// CONTROLLERS
$authController = new AuthController($view, $authService);
$pageController = new PageController($view, $authService, $activityLoggerService);
$reportController = new ReportController($view, $eventRepository, $authService);
$statController = new StatController($view, $authService, $eventRepository, $userRepository);

// VARIABLES
$isLoggedIn = $authService->isLoggedIn();

if(!$isLoggedIn){
    $router->get('/', fn() => header('Location: /login'));

    $router->get('/login', [$authController, 'showLogin']);
    $router->post('/login', [$authController, 'login']);
    
    $router->get('/register', [$authController, 'showRegister']);
    $router->post('/register', [$authController, 'register']);
}

if($isLoggedIn) {
    
    $router->get('/', fn() => header('Location: /page-a'));
    $router->post('/logout', [$authController, 'logout']);
    $router->get('/page-a', [$pageController, 'pageA']);
    $router->post('/page-a/buy-cow', [$pageController, 'buyCow']);

    $router->get('/page-b', [$pageController, 'pageB']);
    $router->post('/page-b/download', [$pageController, 'download']);

    if($authService->currentUser()->isAdmin()) {
        $router->get('/reports', [$reportController, 'report']);
        $router->get('/stats', [$statController, 'stats']);
    }
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);