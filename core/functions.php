<?php 
use core\Response;

function urlis($_SERVER_URI){
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return $uri === $_SERVER_URI;
}

function dd($data){
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
    die();
}

function abort($code=Response::NOT_FOUND){
    http_response_code($code);
      view("views/" . $code . ".php");
    exit;
    
}

function authorize($condition, $code=Response::FORBIDDEN){
    if(!$condition){
        abort($code);
    }
}

function base_path($path){
    return BASE_PATH . $path;
}

function view($path, $attributes = []){
    extract($attributes);
    return require base_path($path);
}

function redirect($path){
    header("location: {$path}");
    exit();
}
function old($key, $default = ''){
    return core\Session::get('old')[$key] ?? $default;
}

function auth_user(){
    if(!isset($_SESSION['user'])){
        return redirect('/login');
    }
}

?>