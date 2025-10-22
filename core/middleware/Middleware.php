<?php 
namespace core\middleware;

use Exception;

class Middleware{

    public const MAP =[
        'auth' => Auth::class,
        'guest' => Guest::class
    ];

   public static function resolve($middleware){
          if($middleware ?? false){

                  $class = self::MAP[$middleware] ?? false;
                  if(!$class){
                    throw new Exception("no class found for this middleware");
                  }

                  (new $class())->handle();

          }
        

   }
}

?>