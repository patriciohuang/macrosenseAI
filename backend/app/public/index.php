<?php
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../vendor/autoload.php';

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;
use App\Core\Container;

// Boot DI container
$container = new Container();
$container->bind('App\Repositories\IUserRepository', 'App\Repositories\UserRepository');
$container->bind('App\Repositories\IMealRepository', 'App\Repositories\MealRepository');
$container->bind('App\Repositories\IGoalRepository', 'App\Repositories\GoalRepository');
$container->bind('App\Services\IUserService',        'App\Services\UserService');
$container->bind('App\Services\IMealService',        'App\Services\MealService');
$container->bind('App\Services\IGoalService',        'App\Services\GoalService');

// Define routes
$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('POST', '/api/auth/register', ['App\Controllers\AuthController', 'register']);
    $r->addRoute('POST', '/api/auth/login',    ['App\Controllers\AuthController', 'login']);

    $r->addRoute('GET',    '/api/meals',        ['App\Controllers\MealController', 'index']);
    $r->addRoute('POST',   '/api/meals',        ['App\Controllers\MealController', 'store']);
    $r->addRoute('GET',    '/api/meals/{id}',   ['App\Controllers\MealController', 'show']);
    $r->addRoute('PUT',    '/api/meals/{id}',   ['App\Controllers\MealController', 'update']);
    $r->addRoute('DELETE', '/api/meals/{id}',   ['App\Controllers\MealController', 'destroy']);

    $r->addRoute('GET',    '/api/goals',        ['App\Controllers\GoalController', 'index']);
    $r->addRoute('POST',   '/api/goals',        ['App\Controllers\GoalController', 'store']);
    $r->addRoute('PUT',    '/api/goals',        ['App\Controllers\GoalController', 'update']);
    $r->addRoute('DELETE', '/api/goals',        ['App\Controllers\GoalController', 'destroy']);
});

// Dispatch
$method    = $_SERVER['REQUEST_METHOD'];
$uri       = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($method, $uri);

switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        break;

    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;

    case FastRoute\Dispatcher::FOUND:
        [$class, $method] = $routeInfo[1];
        $vars = $routeInfo[2];
        try {
            $controller = $container->get($class);
            $controller->$method($vars);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
}