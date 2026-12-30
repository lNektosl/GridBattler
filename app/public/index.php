<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\GameController;
use App\Controllers\MenuController;
use App\Managers\MenuManager;
use App\Services\GridService;
use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;


//Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * Define the routes for the application.
 */
$dispatcher = simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('GET', '/', ['App\Controllers\MenuController', 'index']);
    $r->addRoute('GET', '/{page}', ['App\Controllers\MenuController', 'index']);
    $r->addRoute('POST', '/game/start', ['App\Controllers\GameController', 'gameStart']);
    $r->addRoute('GET', '/game/start', ['App\Controllers\GameController', 'gameStart']);
    //API
    $r->addRoute('POST', '/api/commands', ['App\Controllers\GameController', 'processCommands']);
    $r->addRoute('GET', '/api/new', ['App\Controllers\GameController', 'newGame']);
    $r->addRoute('GET', '/api/menu', ['App\Controllers\MenuController', 'getCommands']);
    $r->addRoute('POST', '/api/menuCommand', ['App\Controllers\MenuController', 'processCommand']);
});

/**
 * Get the request method and URI from the server variables and invoke the dispatcher.
 */
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

/**
 * Switch on the dispatcher result and call the appropriate controller method if found.
 */
// TODO: add a proper HTML view for error states below

// Infrastructure
$eventBus = new App\Events\EventBus();


// Services
$gridService = new App\Services\GridService(
);

// Manager
$menuManager = new App\Managers\MenuManager();
$gameManager = new App\Managers\GameManager(
    $gridService
);

// Controllers
$gameController = new App\Controllers\GameController(
    $gameManager
);
$menuController = new App\Controllers\MenuController($menuManager);

$controllers = [
    App\Controllers\GameController::class => $gameController,
    App\Controllers\MenuController::class => $menuController,
];

switch ($routeInfo[0]) {
    // Handle not found routes
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo 'Not Found';
        break;
    // Handle routes that were invoked with the wrong HTTP method
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo 'Method Not Allowed';
        break;
    // Handle found routes
    case FastRoute\Dispatcher::FOUND:
        $class = $routeInfo[1][0];
        $method = $routeInfo[1][1];
        $grridServicee = new App\Services\GridService();
        $controller = $controllers[$class] ?? new $class();
        $vars = $routeInfo[2];
        $controller->$method($vars);
        break;
    default:
        http_response_code(500);
        echo 'Internal Server Error';
        break;
}
