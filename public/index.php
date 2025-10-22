<?php

session_start();

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'core/functions.php';
require base_path('bootstrap.php');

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
