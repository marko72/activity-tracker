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
$reportController = new ReportController($view, $eventRepository);
$statController = new StatController($view, $eventRepository, $userRepository);

// SHARED VALUES
$currentUser = $authService->currentUser();

$view->share('currentUser', $currentUser);

// MIDDLEWARE
$guest = fn(callable $handler) => fn() => $authService->isLoggedIn()
    ? header('Location: /page-a')
    : $handler();

$auth = fn(callable $handler) => fn() => $authService->isLoggedIn()
    ? $handler()
    : header('Location: /login');

$admin = fn(callable $handler) => fn() => $authService->currentUser()?->isAdmin()
    ? $handler()
    : $router->notFound();

// ROUTES
$router->get('/', fn() => header('Location: ' . ($authService->isLoggedIn() ? '/page-a' : '/login')));

$router->get('/login', $guest([$authController, 'showLogin']));
$router->post('/login', $guest([$authController, 'login']));
$router->get('/register', $guest([$authController, 'showRegister']));
$router->post('/register', $guest([$authController, 'register']));

$router->post('/logout', $auth([$authController, 'logout']));
$router->get('/page-a', $auth([$pageController, 'pageA']));
$router->post('/page-a/buy-cow', $auth([$pageController, 'buyCow']));
$router->get('/page-b', $auth([$pageController, 'pageB']));
$router->post('/page-b/download', $auth([$pageController, 'download']));

$router->get('/stats', $admin([$statController, 'stats']));
$router->get('/reports', $admin([$reportController, 'report']));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);