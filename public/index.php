<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Repository\UserRepository;

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';


$pdo = Database::connect($config['db']);

$router = new Router();

$view = new View(__DIR__ . '/../template');

$router->get('/', function() use($pdo) {
    $users = new UserRepository($pdo);
    
    var_dump($users->findByEmail('admin@example.com'));
    var_dump(['user_by_id' => $users->findById(1)]);
});

$router->get('/login', fn() => print $view->render('auth/login', ['title' => 'Login']));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);