<?php 
namespace core;


class ValidationException extends \Exception
{
     public readonly array  $errors;
     public readonly array $old;

    public static function throw(array $errors,array $old = [])
    {
        $instace = new static;
        $instace->errors = $errors ;
        $instace->old = $old ;
        throw $instace;
    }
}

?>