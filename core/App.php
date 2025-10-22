<?php 

namespace core;

class App {

    public static $container;

public static function setContainer ($container){
    static::$container = $container;
}

public static function resolve($key){
    return static::$container->resolve($key);
}

public static function bind($key,$resolver){
    static::$container->bind($key,$resolver);
}

}

?>