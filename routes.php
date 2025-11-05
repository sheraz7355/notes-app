<?php  

// return [
//     '/' => 'controller/home.php',
//     '/about' => 'controller/about.php',
//     '/notes' => 'controller/notes/index.php',
//     '/show' => 'controller/notes/show.php',
//     '/notes/create' => 'controller/notes/create.php'
// ];

$router->get('/' , '/home.php');
$router->get('/about','/about.php');


$router->get('/notes' , '/notes/index.php')->only('auth');
$router->get('/notes/show' , '/notes/show.php')->only('auth');
$router->get('/notes/create' , '/notes/create.php')->only('auth');
$router->get('/notes/edit','/notes/edit.php')->only('auth');

$router->post('/notes/create','/notes/store.php')->only('auth');

$router->get('/notes/search','/notes/search.php')->only('auth');

$router->patch('/notes/update','/notes/update.php')->only('auth');

$router->delete('/show' , '/notes/destroy.php')->only('auth');

$router->get('/sign_up','/sign_up/create.php')->only('guest');
$router->post('/sign_up/update','/sign_up/update.php')->only('guest');

$router->get('/login','/login/login.php')->only('guest');
$router->post('/login/check','/login/check.php')->only('guest');

$router->get('/logout','/logout.php')->only('auth');
$router->get('/403','/errors/403.php');














?>