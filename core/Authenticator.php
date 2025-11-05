<?php

namespace core;
use core\App;
use core\Session;

class Authenticator {

      public function attempt($email,$password){
          
         
     $user = App::resolve(Database::class)
              ->query("SELECT * FROM users where email = :email",['email'=>$email])->find();

// if returns true means user already existed and if false we should register new one 
if($user){
     if(password_verify($password,$user['password'])){
        $this->login([
            'email' => $email,
            'user_id' => $user['user_id']
        ]);
         return true;
    }
}

    return false;
}


public function login($user){
    $_SESSION['user'] = [
        'email'=>$user['email'],
        'user_id'=>$user['user_id']
    ];
    session_regenerate_id(true);
}   



public function logout(){
    // Clear all session data
            Session::destroy();
           // Destroy the session
            session_regenerate_id(true);
}

      
      
}





?>