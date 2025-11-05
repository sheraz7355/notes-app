<?php 
namespace http\forms;
use core\Validator;
use core\ValidationException;


class LoginForm {
          
    protected $errors = [];


    public function __construct(public array $attributes) {
         if(!Validator::email($attributes['email'])){
    $this->errors['email'] = "Email is invalid";
     }

    if(!Validator::string($attributes['password'],4,15)){
          $this->errors['password'] = "password should between 4 and 15 characters";
         
        }

       
    }

    public static function validate($attributes){
        $instance = new static($attributes);
        return $instance->hasFailed() ? $instance->throw() : $instance;
    }

    public function throw(){
        ValidationException::throw($this->errors(),$this->attributes);
    }

    

public function hasFailed(){
    return !empty($this->errors);
}
    public function errors(){
        return $this->errors;
    }

    public function error($key,$message){
        $this->errors[$key]=$message;
        return $this;
    }

}


?>