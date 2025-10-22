<?php 

namespace core;

use core\middleware\Middleware;

class Router {

    protected $routes = [];
    public function add($uri,$controller,$method){
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => strtoupper($method),
            'middleware'=> null
        ];
    }
     
    public function only($middleware){
        $this->routes[array_key_last($this->routes)]['middleware'] = $middleware;
        return $this;
    }

    public function get($uri,$controller){

    $this->add($uri,$controller,'GET');
            return $this;
    }
     public function post($uri,$controller){

    $this->add($uri,$controller,'POST');
            return $this;
    }
     public function delete ($uri,$controller){

    $this->add($uri,$controller,'DELETE');
            return $this;
    }
     public function patch ($uri,$controller){

     $this->add($uri,$controller,'PATCH');
            return $this;
    }
     public function put ($uri,$controller){

       $this->add($uri,$controller,'PUT');
            return $this;
    }

    public function previous(){
        return $_SERVER['HTTP_REFERER'] ?? '/';
    }

    public function route($uri , $method){
        dd([
    'uri_from_browser' => $uri,
    'method' => $method,
    'routes' => $this->routes
]);

        foreach ($this->routes as $route){
            if($route['uri'] === $uri && $route['method'] === strtoupper($method)){
               Middleware::resolve($route['middleware']);
                return base_path('http/controller'.$route['controller']);
        } 
    }
    $this->abort();
} 
protected function abort($code=404){
     http_response_code(($code));
      view("views/" . $code . ".php");
    exit;
}

}






?>