<?php

session_start();

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'core/functions.php';

function autoclass_loader(){
    spl_autoload_register(function($class){
        $class = str_replace('\\','/',$class);
        require base_path($class . '.php');
    });
}
autoclass_loader();

require base_path('bootstrap.php');
if (isset($_SESSION['user']) && (empty($_SESSION['user']['email']) || empty($_SESSION['user']['user_id']))) {
    unset($_SESSION['user']);
}

use core\Session;
use core\Router;

$router = new Router();

// load routes
require base_path('routes.php');

// normalize URL (important if running from subfolder)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// remove /php-course/public if your URL has that prefix
$uri = str_replace('/php-course/public', '', $uri);

$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

try {
    require $router->route($uri, $method);
} catch (core\ValidationException $e) {
    Session::flash('errors', $e->errors);
    Session::flash('old', $e->old);
    redirect($router->previous());
}

Session::unflash();
