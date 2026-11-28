<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;
use App\Core\View;

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';


$pdo = Database::connect($config['db']);

$router = new Router();

$view = new View(__DIR__ . '/../template');

$router->get('/', fn() => print 'Home');
$router->get('/login', fn() => print $view->render('auth/login', ['title' => 'Login']));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);