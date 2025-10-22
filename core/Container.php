<?php 

namespace core;

use Exception;

class Container{

    protected $bindings = [];

    public function bind($key,$resolver){

       $this->bindings[$key] = $resolver;

    }

    public function resolve($key){

        if(!array_key_exists($key,$this->bindings)){
            throw new Exception("No bindings mathces with the {$key}");
        }

        $resolver = $this->bindings[$key];

        return call_user_func($resolver);
    }




}

?>