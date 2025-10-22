<?php 

namespace core;

class Validator{

    public static function string($value, $min = 1, $max = INF){
        return  strlen(trim($value)) >= $min && strlen($value) <= $max;
    }

    public static function email($value) : bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL);
    } 
    
    public static function password ($value, $min = 4 , $max = 20){
        return strlen($value) >= $min;
    }
}


?>